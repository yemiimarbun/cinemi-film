<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    public function login(): ResponseInterface
    {
        $payload  = $this->getPayload();
        $username = trim((string) ($payload['username'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if ($username === '' || $password === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Username dan kata sandi wajib diisi.',
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'Username atau kata sandi salah.',
            ]);
        }

        $this->setUserSession($user);

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Login berhasil.',
            'user'    => [
                'id'       => (int) $user['id'],
                'username' => $user['username'],
                'role'     => $user['role'],
            ],
        ]);
    }

    public function register(): ResponseInterface
    {
        $payload  = $this->getPayload();
        $username = trim((string) ($payload['username'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if (mb_strlen($username) < 3) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Username minimal 3 karakter.',
            ]);
        }

        if (mb_strlen($password) < 6) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Kata sandi minimal 6 karakter.',
            ]);
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first()) {
            return $this->response->setStatusCode(409)->setJSON([
                'status'  => 409,
                'message' => 'Username sudah terdaftar. Silakan gunakan username lain.',
            ]);
        }

        $userId = $userModel->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'user',
        ], true);

        $user = $userModel->find($userId);
        $this->setUserSession($user);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => 201,
            'message' => 'Pendaftaran berhasil. Anda telah masuk.',
            'user'    => [
                'id'       => (int) $user['id'],
                'username' => $user['username'],
                'role'     => $user['role'],
            ],
        ]);
    }

    public function logout()
    {
        session()->remove(['user_id', 'username', 'role', 'is_logged_in']);

        if ($this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json')) {
            return $this->response->setJSON([
                'status'  => 200,
                'message' => 'Berhasil keluar.',
            ]);
        }

        return redirect()->to(site_url('/'));
    }

    public function resetPassword(): ResponseInterface
    {
        $payload         = $this->getPayload();
        $identifier      = trim((string) ($payload['email'] ?? $payload['username'] ?? ''));
        $password        = (string) ($payload['password'] ?? '');
        $confirmPassword = (string) ($payload['confirm_password'] ?? '');

        if ($identifier === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Email wajib diisi.',
            ]);
        }

        if (mb_strlen($password) < 6) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Kata sandi baru minimal 6 karakter.',
            ]);
        }

        if ($password !== $confirmPassword) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Kata sandi baru dan konfirmasi kata sandi tidak cocok.',
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->where('username', $identifier)->first();

        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Email tidak ditemukan. Pastikan email sudah terdaftar.',
            ]);
        }

        $userModel->update($user['id'], [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.',
        ]);
    }

    private function setUserSession(array $user): void
    {
        session()->set([
            'user_id'      => (int) $user['id'],
            'username'     => $user['username'],
            'role'         => $user['role'] ?? 'user',
            'is_logged_in' => true,
        ]);
    }

    private function getPayload(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json)) {
            return $json;
        }

        return $this->request->getPost() ?? [];
    }
}
