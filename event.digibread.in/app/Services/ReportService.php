<?php

namespace App\Services;

use App\Models\Event;
use App\Models\College;
use App\Models\VendorApplication;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportService
{
    /**
     * Generate event revenue report
     */
    public function generateEventReport(Event $event, string $format = 'pdf')
    {
        $data = [
            'event' => $event,
            'applications' => $event->applications()->with(['vendor.vendorProfile', 'stall', 'category'])->get(),
            'total_revenue' => $event->applications()->where('payment_status', 'success')->sum('total_amount'),
            'total_applications' => $event->applications()->count(),
            'approved_applications' => $event->applications()->where('status', 'approved')->count(),
            'stall_occupancy' => [
                'total' => $event->stalls()->count(),
                'booked' => $event->stalls()->where('status', 'booked')->count(),
                'available' => $event->stalls()->where('status', 'available')->count(),
            ],
        ];

        if ($format === 'pdf') {
            return $this->generatePDFReport('reports.event', $data, "event-{$event->id}-report.pdf");
        }

        return $this->generateExcelReport($data);
    }

    /**
     * Generate college revenue report
     */
    public function generateCollegeReport(College $college, $startDate, $endDate)
    {
        $applications = VendorApplication::whereHas('event', function($q) use ($college) {
                $q->where('college_id', $college->id);
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['event', 'vendor.vendorProfile'])
            ->get();

        $data = [
            'college' => $college,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'applications' => $applications,
            'total_revenue' => $applications->where('payment_status', 'success')->sum('total_amount'),
            'total_commission' => $applications->where('payment_status', 'success')->sum('commission_amount'),
            'events_count' => $applications->pluck('event_id')->unique()->count(),
        ];

        return $this->generatePDFReport('reports.college', $data, "college-{$college->id}-report.pdf");
    }

    /**
     * Generate PDF report
     */
    protected function generatePDFReport(string $view, array $data, string $filename)
    {
        $pdf = Pdf::loadView($view, $data);
        return $pdf->download($filename);
    }

    /**
     * Generate Excel report
     */
    protected function generateExcelReport(array $data)
    {
        // Implementation with Laravel Excel
        // return Excel::download(new EventExport($data), 'report.xlsx');
    }
}