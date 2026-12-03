<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|string|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('logged_in')) {
            $session->setFlashdata('error', 'Silakan masuk terlebih dahulu untuk mengakses sistem.');
            return redirect()->to(base_url('login'));
        }

        // Cek jika rute membutuhkan role tertentu, misal 'admin'
        if (! empty($arguments) && in_array('admin', $arguments, true)) {
            if ($session->get('role') !== 'admin') {
                if ($request->isAJAX()) {
                    return response()->setStatusCode(403)->setJSON([
                        'status'  => 'error',
                        'message' => 'Akses ditolak: Hanya role admin yang diizinkan.',
                    ]);
                }

                $session->setFlashdata('error', 'Akses ditolak: Tindakan ini hanya boleh dilakukan oleh Administrator.');
                return redirect()->back();
            }
        }
    }

    /**
     * We don't have anything to do here.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}

