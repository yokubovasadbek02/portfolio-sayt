<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Submission;

class SubmissionController extends Controller
{
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx'];

    public function showForm(): void
    {
        Auth::requireAuth();
        $this->view('submissions/create', [], null);
    }

    public function store(): void
    {
        Auth::requireAuth();

        $portfolioUrl = trim((string) ($_POST['portfolio_url'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));
        $file = $_FILES['resume'] ?? null;

        if ($portfolioUrl === '' || !filter_var($portfolioUrl, FILTER_VALIDATE_URL)) {
            $this->view('submissions/create', [
                'error' => 'To‘g‘ri portfolio havolasini kiriting (masalan: https://...).',
                'old'   => ['portfolio_url' => $portfolioUrl, 'note' => $note],
            ], null);
            return;
        }

        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->view('submissions/create', [
                'error' => 'Rezyume faylini yuklang (pdf, doc, docx).',
                'old'   => ['portfolio_url' => $portfolioUrl, 'note' => $note],
            ], null);
            return;
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            $this->view('submissions/create', [
                'error' => 'Faqat pdf, doc yoki docx formatidagi fayllar qabul qilinadi.',
                'old'   => ['portfolio_url' => $portfolioUrl, 'note' => $note],
            ], null);
            return;
        }

        $uploadDir = BASE_PATH . '/public/uploads/resumes';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $safeName = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . '/' . $safeName;

        if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
            $this->view('submissions/create', [
                'error' => 'Faylni saqlashda xatolik yuz berdi.',
                'old'   => ['portfolio_url' => $portfolioUrl, 'note' => $note],
            ], null);
            return;
        }

        $relativePath = '/uploads/resumes/' . $safeName;
        Submission::create((int) Auth::id(), $portfolioUrl, $relativePath, $note);

        $this->view('submissions/create', [
            'success' => 'Portfolio va rezyume muvaffaqiyatli yuborildi!',
        ], null);
    }

    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_ADMIN, Auth::ROLE_OPERATOR]);

        $submissions = Submission::allWithUsers();
        $this->view('submissions/index', [
            'submissions' => $submissions,
        ], null);
    }
}
