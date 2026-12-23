<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Submission;

class SubmissionController extends Controller
{
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx'];
    private const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5 MB
    private const MAX_NOTE_LENGTH = 2000;
    private const ALLOWED_MIME_TYPES = [
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword', 'application/CDFV2', 'application/vnd.ms-office', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    ];

    public function showForm(): void
    {
        Auth::requireAuth();

        $success = $_SESSION['flash_success'] ?? null;
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('submissions/create', [
            'mySubmissions' => Submission::allByUser((int) Auth::id()),
            'success'       => $success,
            'error'         => $error,
        ], null);
    }

    public function store(): void
    {
        Auth::requireAuth();
        $userId = (int) Auth::id();

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->view('submissions/create', [
                'error'         => 'Xavfsizlik tekshiruvi muvaffaqiyatsiz tugadi. Sahifani yangilab qayta urinib ko‘ring.',
                'mySubmissions' => Submission::allByUser($userId),
            ], null);
            return;
        }

        $portfolioUrl = trim((string) ($_POST['portfolio_url'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));
        $file = $_FILES['resume'] ?? null;
        $old = ['portfolio_url' => $portfolioUrl, 'note' => $note];

        if (!$this->isValidPortfolioUrl($portfolioUrl)) {
            $this->view('submissions/create', [
                'error'         => 'To‘g‘ri portfolio havolasini kiriting (http:// yoki https:// bilan).',
                'old'           => $old,
                'mySubmissions' => Submission::allByUser($userId),
            ], null);
            return;
        }

        if ($this->textLength($note) > self::MAX_NOTE_LENGTH) {
            $this->view('submissions/create', [
                'error'         => 'Izoh 2000 belgidan oshmasligi kerak.',
                'old'           => $old,
                'mySubmissions' => Submission::allByUser($userId),
            ], null);
            return;
        }

        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $this->view('submissions/create', [
                'error'         => 'Rezyume faylini yuklang (pdf, doc, docx).',
                'old'           => $old,
                'mySubmissions' => Submission::allByUser($userId),
            ], null);
            return;
        }

        $upload = $this->handleResumeUpload($file);
        if (isset($upload['error'])) {
            $this->view('submissions/create', [
                'error'         => $upload['error'],
                'old'           => $old,
                'mySubmissions' => Submission::allByUser($userId),
            ], null);
            return;
        }

        Submission::create($userId, $portfolioUrl, $upload['path'], $note);

        $this->view('submissions/create', [
            'success'       => 'Portfolio va rezyume muvaffaqiyatli yuborildi!',
            'mySubmissions' => Submission::allByUser($userId),
        ], null);
    }

    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_ADMIN, Auth::ROLE_OPERATOR]);

        $success = $_SESSION['flash_success'] ?? null;
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $submissions = Submission::allWithUsers();
        $this->view('submissions/index', [
            'submissions' => $submissions,
            'success'     => $success,
            'error'       => $error,
        ], null);
    }

    public function edit(): void
    {
        Auth::requireAuth();

        $id = $this->parsePositiveId($_GET['id'] ?? null);
        if ($id === null) {
            http_response_code(400);
            echo 'Noto‘g‘ri ariza ID.';
            return;
        }

        $submission = Submission::findById($id);
        if ($submission === null) {
            http_response_code(404);
            echo 'Ariza topilmadi.';
            return;
        }

        if (!$this->canManage($submission)) {
            $this->denyForbidden();
        }

        $backUrl = $this->safeRedirectTarget($_GET['from'] ?? null);
        $this->view('submissions/edit', [
            'submission' => $submission,
            'backUrl'    => $backUrl,
        ], null);
    }

    public function update(): void
    {
        Auth::requireAuth();
        $backUrl = $this->safeRedirectTarget($_POST['redirect_to'] ?? null);

        $id = $this->parsePositiveId($_POST['id'] ?? null);
        if ($id === null) {
            http_response_code(400);
            echo 'Noto‘g‘ri ariza ID.';
            return;
        }

        $submission = Submission::findById($id);
        if ($submission === null) {
            http_response_code(404);
            echo 'Ariza topilmadi.';
            return;
        }

        if (!$this->canManage($submission)) {
            $this->denyForbidden();
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->view('submissions/edit', [
                'submission' => $submission,
                'backUrl'    => $backUrl,
                'error'      => 'Xavfsizlik tekshiruvi muvaffaqiyatsiz tugadi. Sahifani yangilab qayta urinib ko‘ring.',
            ], null);
            return;
        }

        $portfolioUrl = trim((string) ($_POST['portfolio_url'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));
        $old = ['portfolio_url' => $portfolioUrl, 'note' => $note];

        if (!$this->isValidPortfolioUrl($portfolioUrl)) {
            $this->view('submissions/edit', [
                'submission' => $submission,
                'backUrl'    => $backUrl,
                'error'      => 'To‘g‘ri portfolio havolasini kiriting (http:// yoki https:// bilan).',
                'old'        => $old,
            ], null);
            return;
        }

        if ($this->textLength($note) > self::MAX_NOTE_LENGTH) {
            $this->view('submissions/edit', [
                'submission' => $submission,
                'backUrl'    => $backUrl,
                'error'      => 'Izoh 2000 belgidan oshmasligi kerak.',
                'old'        => $old,
            ], null);
            return;
        }

        $newResumePath = null;
        $file = $_FILES['resume'] ?? null;
        if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = $this->handleResumeUpload($file);
            if (isset($upload['error'])) {
                $this->view('submissions/edit', [
                    'submission' => $submission,
                    'backUrl'    => $backUrl,
                    'error'      => $upload['error'],
                    'old'        => $old,
                ], null);
                return;
            }
            $newResumePath = $upload['path'];
        }

        $updated = Submission::update($id, $portfolioUrl, $newResumePath, $note);
        if (!$updated) {
            if ($newResumePath !== null) {
                $this->deleteResumeFile($newResumePath);
            }
            $this->view('submissions/edit', [
                'submission' => $submission,
                'backUrl'    => $backUrl,
                'error'      => 'Arizani yangilashda xatolik yuz berdi.',
                'old'        => $old,
            ], null);
            return;
        }

        if ($newResumePath !== null) {
            $this->deleteResumeFile($submission['resume_path'] ?? null);
        }

        $_SESSION['flash_success'] = 'Ariza muvaffaqiyatli yangilandi.';
        $this->redirect($backUrl);
    }

    public function destroy(): void
    {
        Auth::requireAuth();
        $redirectTo = $this->safeRedirectTarget($_POST['redirect_to'] ?? null);

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $_SESSION['flash_error'] = 'Xavfsizlik tekshiruvi muvaffaqiyatsiz tugadi.';
            $this->redirect($redirectTo);
        }

        $id = $this->parsePositiveId($_POST['id'] ?? null);
        if ($id === null) {
            http_response_code(400);
            $_SESSION['flash_error'] = 'Noto‘g‘ri ariza ID.';
            $this->redirect($redirectTo);
        }

        $submission = Submission::findById($id);
        if ($submission === null) {
            http_response_code(404);
            $_SESSION['flash_error'] = 'O‘chiriladigan ariza topilmadi.';
            $this->redirect($redirectTo);
        }

        if (!$this->canManage($submission)) {
            $this->denyForbidden();
        }

        if (Submission::delete($id)) {
            $this->deleteResumeFile($submission['resume_path'] ?? null);
            $_SESSION['flash_success'] = 'Ariza muvaffaqiyatli o‘chirildi.';
        } else {
            $_SESSION['flash_error'] = 'Arizani o‘chirishda xatolik yuz berdi.';
        }

        $this->redirect($redirectTo);
    }

    private function safeRedirectTarget(mixed $rawTarget): string
    {
        $target = is_string($rawTarget) ? trim($rawTarget) : '';
        if ($target === 'submit' || $target === '/submit') {
            return '/submit';
        }

        return '/submissions';
    }

    private function parsePositiveId(mixed $rawId): ?int
    {
        $id = filter_var($rawId, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $id === false ? null : (int) $id;
    }

    private function canManage(array $submission): bool
    {
        return Auth::hasRole([Auth::ROLE_ADMIN, Auth::ROLE_OPERATOR])
            || (int) ($submission['user_id'] ?? 0) === (int) Auth::id();
    }

    private function denyForbidden(): never
    {
        http_response_code(403);
        echo 'Sizda bu amalni bajarish uchun ruxsat yo‘q.';
        exit;
    }

    private function isValidPortfolioUrl(string $url): bool
    {
        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true);
    }

    private function textLength(string $text): int
    {
        return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
    }

    private function handleResumeUpload(array $file): array
    {
        $errorCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($errorCode !== UPLOAD_ERR_OK) {
            return ['error' => 'Rezyume faylini yuklashda xatolik yuz berdi.'];
        }

        $fileSize = (int) ($file['size'] ?? 0);
        if ($fileSize <= 0 || $fileSize > self::MAX_FILE_SIZE) {
            return ['error' => 'Fayl hajmi 5 MB dan oshmasligi kerak.'];
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            return ['error' => 'Faqat pdf, doc yoki docx formatidagi fayllar qabul qilinadi.'];
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            return ['error' => 'Yuklangan fayl haqiqiy emas.'];
        }

        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mimeType = (string) finfo_file($finfo, $tmpName);
                finfo_close($finfo);
                $allowedMimes = self::ALLOWED_MIME_TYPES[$ext] ?? [];
                if ($mimeType !== '' && !in_array($mimeType, $allowedMimes, true)) {
                    return ['error' => 'Fayl turi kengaytmasiga mos kelmadi.'];
                }
            }
        }

        $uploadDir = BASE_PATH . '/public/uploads/resumes';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $safeName = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . '/' . $safeName;

        if (!move_uploaded_file($tmpName, $targetPath)) {
            return ['error' => 'Faylni saqlashda xatolik yuz berdi.'];
        }

        return ['path' => '/uploads/resumes/' . $safeName];
    }

    private function deleteResumeFile(?string $relativePath): void
    {
        if (!is_string($relativePath) || !str_starts_with($relativePath, '/uploads/resumes/')) {
            return;
        }

        $fileName = basename($relativePath);
        $fullPath = BASE_PATH . '/public/uploads/resumes/' . $fileName;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
