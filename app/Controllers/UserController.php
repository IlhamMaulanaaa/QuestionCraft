<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class UserController extends BaseController
{
  public function index()
  {
    return view('login');
  }

  public function login()
  {
    $userModel = new UserModel();

    $user = $userModel
      ->where('username', $this->request->getPost('username'))
      ->first();

    if ($user && password_verify($this->request->getPost('password'), $user['password'])) {

      session()->set([
        'username' => $user['username'],
        'logged_in' => true,
      ]);

      return redirect()->to('/dashboard');
    }

    return redirect()->back()->with('error', 'Login gagal');
  }

  public function logout()
  {
    session()->destroy();
    return redirect()->to('/login');
  }

  public function registerView()
  {
    return view('register');
  }

 public function register()
  {
      helper(['form']);

      $rules = [
          'name'     => 'required|min_length[3]',
          'username' => 'required|min_length[3]',
          'password' => 'required|min_length[6]',
      ];

      // cek validasi
      if (!$this->validate($rules)) {
          return redirect()->back()
              ->withInput()
              ->with('error', 'Input tidak valid');
      }

      $userModel = new UserModel();

      // cek username sudah ada atau belum
      if ($userModel->where('username', $this->request->getPost('username'))->first()) {
          return redirect()->back()->with('error', 'Username sudah digunakan');
      }

      // simpan data
      $userModel->insert([
          'name'     => $this->request->getPost('name'),
          'username' => $this->request->getPost('username'),
          'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
      ]);

      return redirect()->to('/dashboard')->with('success', 'Register berhasil');
  }

}
