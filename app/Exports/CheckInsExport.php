<?php

namespace App\Exports;

use App\Models\CheckIn;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CheckInsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $search;
    protected $date;
    protected $sortBy;
    protected $sortDirection;

    public function __construct($search = '', $date = '', $sortBy = 'created_at', $sortDirection = 'desc')
    {
        $this->search = $search;
        $this->date = $date;
        $this->sortBy = $sortBy;
        $this->sortDirection = $sortDirection;
    }

    public function query()
    {
        $query = CheckIn::query()->with('user');

        if ($this->sortBy === 'user.name') {
            $query->join('users', 'check_ins.user_id', '=', 'users.id')
                  ->select('check_ins.*')
                  ->orderBy('users.name', $this->sortDirection);
        } else {
            $query->orderBy($this->sortBy, $this->sortDirection);
        }

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->date) {
            $query->whereDate('date', $this->date);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'Member Name',
            'Member Email',
            'Check-in Date',
            'Check-in Time',
            'Streak',
        ];
    }

    public function map($checkIn): array
    {
        return [
            $checkIn->user->name,
            $checkIn->user->email,
            $checkIn->date->format('Y-m-d'),
            $checkIn->created_at->format('H:i:s'),
            CheckIn::getStreak($checkIn->user_id),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
