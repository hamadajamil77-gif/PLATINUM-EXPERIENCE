<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\VenueSection;
use App\Models\Seat;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SeatController extends Controller
{
    public function index(Venue $venue, VenueSection $section)
    {
        $this->checkSection($venue, $section);

        $seats = $section->seats()
            ->orderBy('row_label')
            ->orderBy('seat_number')
            ->paginate(30);

        return view('admin.seats.index', compact(
            'venue',
            'section',
            'seats'
        ));
    }

    public function create(Venue $venue, VenueSection $section)
    {
        $this->checkSection($venue, $section);

        return view('admin.seats.create', compact(
            'venue',
            'section'
        ));
    }

    public function store(Request $request, Venue $venue, VenueSection $section)
    {
        $this->checkSection($venue, $section);

        $validated = $request->validate([
            'row_label' => ['required', 'string', 'max:50'],
            'seat_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('seats', 'seat_number')
                    ->where('venue_section_id', $section->id)
                    ->where('row_label', $request->row_label),
            ],
            'seat_code' => ['nullable', 'string', 'max:100'],
            'position_x' => ['nullable', 'numeric', 'min:0'],
            'position_y' => ['nullable', 'numeric', 'min:0'],
            'seat_type' => [
                'required',
                Rule::in(['standard', 'vip', 'vvip', 'accessible']),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $section->seats()->create($validated);

        return redirect()
            ->route('admin.venues.sections.seats.index', [$venue, $section])
            ->with('success', 'تمت إضافة المقعد بنجاح');
    }

    /**
     * إنشاء المقاعد بشكل جماعي.
     */
    public function bulkCreate(Venue $venue, VenueSection $section)
    {
        $this->checkSection($venue, $section);

        return view('admin.seats.bulk-create', compact(
            'venue',
            'section'
        ));
    }

    /**
     * حفظ المقاعد المنشأة بشكل جماعي.
     */
    public function bulkStore(
        Request $request,
        Venue $venue,
        VenueSection $section
    ) {
        $this->checkSection($venue, $section);

        $validated = $request->validate([
            'row_prefix' => ['required', 'string', 'max:10'],
            'start_row' => ['required', 'integer', 'min:1', 'max:100'],
            'rows_count' => ['required', 'integer', 'min:1', 'max:100'],
            'seats_per_row' => ['required', 'integer', 'min:1', 'max:200'],
            'start_seat_number' => ['required', 'integer', 'min:1', 'max:9999'],
            'seat_type' => [
                'required',
                Rule::in(['standard', 'vip', 'vvip', 'accessible']),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $totalSeats = $validated['rows_count'] * $validated['seats_per_row'];

        if ($totalSeats > 5000) {
            throw ValidationException::withMessages([
                'rows_count' => 'الحد الأقصى لإنشاء 5000 مقعد في العملية الواحدة.',
            ]);
        }

        $prefix = strtoupper($validated['row_prefix']);
        $startRow = $validated['start_row'];
        $rowsCount = $validated['rows_count'];
        $seatsPerRow = $validated['seats_per_row'];
        $startSeat = $validated['start_seat_number'];

        $active = $request->boolean('is_active');

        $newSeats = [];
        $now = now();

        for ($row = 0; $row < $rowsCount; $row++) {
            $rowLabel = $prefix . ($startRow + $row);

            for ($seat = 0; $seat < $seatsPerRow; $seat++) {
                $seatNumber = (string) ($startSeat + $seat);

                $newSeats[] = [
                    'venue_section_id' => $section->id,
                    'row_label' => $rowLabel,
                    'seat_number' => $seatNumber,
                    'seat_code' => $rowLabel . '-' . str_pad($seatNumber, 2, '0', STR_PAD_LEFT),
                    'position_x' => null,
                    'position_y' => null,
                    'seat_type' => $validated['seat_type'],
                    'is_active' => $active,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        $duplicates = DB::table('seats')
            ->where('venue_section_id', $section->id)
            ->where(function ($query) use ($prefix, $startRow, $rowsCount) {
                for ($row = 0; $row < $rowsCount; $row++) {
                    $query->orWhere('row_label', $prefix . ($startRow + $row));
                }
            })
            ->exists();

        if ($duplicates) {
            throw ValidationException::withMessages([
                'start_row' => 'توجد مقاعد مسبقاً في أحد الصفوف المحددة. اختر نطاق صفوف آخر.',
            ]);
        }

        DB::transaction(function () use ($newSeats) {
            foreach (array_chunk($newSeats, 500) as $chunk) {
                Seat::insert($chunk);
            }
        });

        return redirect()
            ->route('admin.venues.sections.seats.index', [$venue, $section])
            ->with('success', 'تم إنشاء ' . $totalSeats . ' مقعد بنجاح');
    }

    public function edit(Venue $venue, VenueSection $section, Seat $seat)
    {
        $this->checkSection($venue, $section);
        $this->checkSeat($section, $seat);

        return view('admin.seats.edit', compact(
            'venue',
            'section',
            'seat'
        ));
    }

    public function update(
        Request $request,
        Venue $venue,
        VenueSection $section,
        Seat $seat
    ) {
        $this->checkSection($venue, $section);
        $this->checkSeat($section, $seat);

        $validated = $request->validate([
            'row_label' => ['required', 'string', 'max:50'],
            'seat_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('seats', 'seat_number')
                    ->where('venue_section_id', $section->id)
                    ->where('row_label', $request->row_label)
                    ->ignore($seat->id),
            ],
            'seat_code' => ['nullable', 'string', 'max:100'],
            'position_x' => ['nullable', 'numeric', 'min:0'],
            'position_y' => ['nullable', 'numeric', 'min:0'],
            'seat_type' => [
                'required',
                Rule::in(['standard', 'vip', 'vvip', 'accessible']),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $seat->update($validated);

        return redirect()
            ->route('admin.venues.sections.seats.index', [$venue, $section])
            ->with('success', 'تم تحديث المقعد بنجاح');
    }

    public function destroy(
        Venue $venue,
        VenueSection $section,
        Seat $seat
    ) {
        $this->checkSection($venue, $section);
        $this->checkSeat($section, $seat);

        $seat->delete();

        return redirect()
            ->route('admin.venues.sections.seats.index', [$venue, $section])
            ->with('success', 'تم حذف المقعد بنجاح');
    }

    private function checkSection(Venue $venue, VenueSection $section): void
    {
        abort_unless($section->venue_id === $venue->id, 404);
    }

    private function checkSeat(VenueSection $section, Seat $seat): void
    {
        abort_unless($seat->venue_section_id === $section->id, 404);
    }
}
