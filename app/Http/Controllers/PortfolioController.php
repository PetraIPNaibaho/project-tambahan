<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolio = config('portfolio');

        return view('portfolio', [
            'meta' => $portfolio['meta'],
            'navigation' => $portfolio['navigation'],
            'home' => $portfolio['home'],
            'about' => $portfolio['about'],
            'learningMaterials' => $portfolio['learning_materials'],
            'projects' => $portfolio['projects'],
            'documentation' => $portfolio['documentation'],
            'reflection' => $portfolio['reflection'],
        ]);
    }

    public function downloadReport(): BinaryFileResponse|RedirectResponse
    {
        $downloadUrl = config('portfolio.projects.report_project.download_url');

        if (is_string($downloadUrl) && str_starts_with($downloadUrl, 'http')) {
            return redirect()->away($downloadUrl);
        }

        $relativePath = is_string($downloadUrl) && $downloadUrl !== ''
            ? ltrim($downloadUrl, '/')
            : 'documents/Laporan-Proyek-Riset-Kelompok-3-Etika-Profesi.docx';

        $filePath = public_path($relativePath);

        abort_unless(is_file($filePath), 404, 'File laporan belum tersedia.');

        return response()->download(
            $filePath,
            basename($filePath),
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']
        );
    }
}
