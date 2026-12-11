<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $role = $session->get('user_role');

        if (!$session->get('is_logged_in') && !$session->get('user_id')) {
            $session->setFlashdata('flash_error', 'Please sign in to access this resource.');
            return redirect()->to('/login.php');
        }

        if (!empty($arguments) && !in_array($role, $arguments, true)) {
            $session->setFlashdata('flash_error', 'Access denied: insufficient permissions for your role.');
            return redirect()->to('/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
