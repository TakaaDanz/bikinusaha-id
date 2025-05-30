<?php

namespace App\Helpers;

use RealRashid\SweetAlert\Facades\Alert;

trait AlertHelper
{
    /**
     * Menampilkan alert dinamis
     *
     * @param string $status   success | error | info | warning
     * @param string $title    Judul pesan
     * @param string $message  Isi pesan
     * @param string|null $route  Nama route jika ingin redirect
     * @param bool $isBack Jika true, akan redirect ke halaman sebelumnya
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function showAlert($status, $title, $message = '', $route = null, $isBack = false)
    {
        Alert::$status($title, $message);
        if ($isBack) {
            return back();
        }
        if ($route) {
            return redirect()->route($route);
        }
        return redirect('/');
    }

}
