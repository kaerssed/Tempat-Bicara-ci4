<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'temat_bicara'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        date_default_timezone_set('Asia/Jakarta');
    }

    protected function currentUser(): ?array
    {
        $users = new UserModel();
        $userId = session()->get('user_id');
        if (!$userId) {
            $rawToken = $this->request->getCookie('tb_remember');
            if ($rawToken) {
                $remembered = $users->where('remember_token', hash('sha256', $rawToken))->first();
                if ($remembered && isAdult($remembered['birth_date'] ?? null)) {
                    $userId = (int) $remembered['id'];
                    session()->set('user_id', $userId);
                }
            }
        }
        if (!$userId) return null;
        $user = $users->find((int)$userId);
        if (!$user || !isAdult($user['birth_date'] ?? null)) {
            session()->destroy();
            setcookie('tb_remember', '', time() - 3600, '/');
            return null;
        }
        return $user;
    }

    protected function db()
    {
        return \Config\Database::connect();
    }

    protected function json(array $payload, int $status = 200)
    {
        return $this->response->setStatusCode($status)->setJSON($payload);
    }
}
