<?php namespace App\Controllers;

use App\Models\AdminModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        // Jika sudah login, langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/login');
    }

    public function doLogin()
    {
        $session = session();
        $model = new AdminModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari username di tabel admin
        $admin = $model->where('username', $username)->first();

        if ($admin) {
            // Verifikasi password hash
            if (password_verify($password, $admin['password'])) {
                $session->set([
                    'id_admin'   => $admin['id_admin'],
                    'username'   => $admin['username'],
                    'isLoggedIn' => true
                ]);
                return redirect()->to('/admin/dashboard');
            } else {
                $session->setFlashdata('error', 'Password salah.');
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan.');
        }

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin');
    }
}
