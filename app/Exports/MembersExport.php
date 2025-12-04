<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MembersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $search;
    protected $sortBy;
    protected $sortDirection;

    public function __construct($search = '', $sortBy = 'created_at', $sortDirection = 'desc')
    {
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortDirection = $sortDirection;
    }

    public function query()
    {
        return User::query()
            ->with('subscriptions')
            ->whereHas('subscriptions', function ($query) {
                return $query->where('start_at', '<=', now())
                    ->where('expired_at', '>=', now());
            })
            ->where('role', User::ROLE_PUBLIC)
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Phone',
            'Gender',
            'Membership',
            'Membership Status',
            'Expires At',
            'Joined Date',
        ];
    }

    public function map($member): array
    {
        $activeSub = $member->activeSubscriptions()->first();

        return [
            $member->name,
            $member->email,
            $member->phone ?? 'N/A',
            $member->gender ?? 'N/A',
            $activeSub ? ucfirst($activeSub->membership) : 'N/A',
            $activeSub ? 'Active' : 'Inactive',
            $activeSub ? $activeSub->expired_at->format('Y-m-d') : 'N/A',
            $member->created_at->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
