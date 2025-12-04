<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EventsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function query()
    {
        return Event::query()
            ->withCount('eventUsers')
            ->orderBy('start_at', 'asc');
    }

    public function headings(): array
    {
        return [
            'Event Name',
            'Description',
            'Start Date',
            'End Date',
            'Visibility',
            'Total Participants',
            'Created Date',
        ];
    }

    public function map($event): array
    {
        return [
            $event->name,
            strip_tags($event->description),
            $event->start_at->format('Y-m-d H:i'),
            $event->end_at ? $event->end_at->format('Y-m-d H:i') : 'N/A',
            $event->is_public ? 'Public' : 'Private',
            $event->event_users_count ?? 0,
            $event->created_at->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
