<?php

namespace App\Http\Controllers\GA;

use App\Enums\GaDocumentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGaLogEntryRequest;
use App\Models\GaLogEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GaLogBookController extends Controller
{
    /**
     * Show the GA log book page.
     */
    public function index(): View
    {
        $query = GaLogEntry::query()
            ->with('creator')
            ->latest('entry_date');

        if ($type = request('type')) {
            $query->where('document_type', $type);
        }

        if ($year = request('year')) {
            $query->whereYear('entry_date', $year);
        }

        $entries = $query->paginate(15)->withQueryString();

        return view('ga-log-book.index', [
            'entries' => $entries,
            'types' => GaDocumentType::cases(),
            'years' => GaLogEntry::query()
                ->selectRaw('YEAR(entry_date) as year')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year'),
        ]);
    }

    /**
     * Store a new GA log entry with an automatically generated letter number.
     */
    public function store(StoreGaLogEntryRequest $request): RedirectResponse
    {
        /** @var GaDocumentType $type */
        $type = GaDocumentType::from($request->validated('document_type'));
        $entryDate = Carbon::parse($request->validated('entry_date'));

        $data = $request->validated();
        unset($data['attachment']);

        $data['document_type'] = $type->value;
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('ga-log-entry', 'local');
        }

        $entry = DB::transaction(function () use ($data, $type, $entryDate) {
            if ($type->isLetter()) {
                $data['document_number'] = $this->generateLetterNumber($entryDate);
            }

            return GaLogEntry::query()->create($data);
        });

        return redirect()->route('ga-log-book.index')
            ->with('success', $entry->document_number
                ? "Entri berhasil disimpan dengan nomor {$entry->document_number}."
                : 'Entri berhasil disimpan.');
    }

    /**
     * Delete a GA log entry.
     */
    public function destroy(GaLogEntry $entry): RedirectResponse
    {
        if ($entry->attachment_path) {
            Storage::disk('local')->delete($entry->attachment_path);
        }

        $entry->delete();

        return redirect()->route('ga-log-book.index')->with('success', 'Entri dihapus.');
    }

    /**
     * Download a GA log entry attachment.
     */
    public function download(GaLogEntry $entry): StreamedResponse|RedirectResponse
    {
        if (! $entry->attachment_path) {
            return back()->with('error', 'Lampiran tidak tersedia.');
        }

        return Storage::disk('local')->download($entry->attachment_path, basename($entry->attachment_path));
    }

    /**
     * Generate the next letter number: GA/{sequence}/{romanMonth}/{year}.
     */
    private function generateLetterNumber(Carbon $entryDate): string
    {
        $year = $entryDate->year;
        $sequence = GaLogEntry::query()
            ->whereYear('entry_date', $year)
            ->whereIn('document_type', [GaDocumentType::SuratMasuk->value, GaDocumentType::SuratKeluar->value])
            ->whereNotNull('document_number')
            ->count() + 1;

        return sprintf('GA/%04d/%s/%d', $sequence, self::romanMonth($entryDate->month), $year);
    }

    /**
     * Convert a month number (1-12) to Roman numerals.
     */
    private static function romanMonth(int $month): string
    {
        return [
            'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII',
        ][$month - 1];
    }
}
