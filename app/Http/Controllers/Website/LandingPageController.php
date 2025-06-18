<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Library Installer
use RealRashid\SweetAlert\Facades\Alert;

// Models
use App\Models\User;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Merchant;

use App\Models\Whatsapp;
use App\Models\Contact;
use App\Models\Galery;
use App\Models\Banner;
use App\Models\Schedule;
use App\Models\Testimonial;
use App\Models\SettingContent;
use App\Models\FromContact;

// Helper
use App\Helpers\Media;

class LandingPageController extends Controller
{
    public $view_landing = 'website.landing.';
    public $view_about = 'website.about.';
    public $view_service = 'website.service.';
    public $view_product = 'website.product.';
    public $view_contact = 'website.contact.';
    public $view_gallery = 'website.gallery.';

    public $route = 'website.landings.';

    public $title = 'Beranda';
    public $title_about = 'Tentang Kami';
    public $title_service = 'Produk & Layanan';
    public $title_contact = 'Kontak';
    public $title_gallery = 'Galeri';

    private $pathTestimonial = 'banner/';

    use Media;

    function formatWhatsappCTA($number)
    {
        $number = preg_replace('/\D/', '', $number);
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }

        return '62' . ltrim($number, '62');
    }

    function formatWhatsappView($number)
    {
        $number = preg_replace('/\D/', '', $number);
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }
        $number = '+62 ' . substr($number, 2);
        return preg_replace('/(\d{3})(\d{4})(\d{4})/', '$1 $2 $3', $number);
    }


    public function __construct(Request $request)
    {
        View::share('route', $this->route);

        View::share('view_landing', $this->view_landing);
        View::share('view_about', $this->view_about);
        View::share('view_service', $this->view_service);
        View::share('view_product', $this->view_product);
        View::share('view_contact', $this->view_contact);
        View::share('view_gallery', $this->view_gallery);

        View::share('title', $this->title);
        View::share('title_about', $this->title_about);
        View::share('title_service', $this->title_service);
        View::share('title_contact', $this->title_contact);
        View::share('title_gallery', $this->title_gallery);
    }

    /**
     * index
     */

    public function index()
    {
        $products = Product::with('merchant')->latest()->take(8)->get();
        $sadan = Merchant::with('product', 'user')->latest()->take(8)->get();
        return view($this->view_landing . 'index', compact('products', 'sadan'));
    }


    /**
     * about
     */
    public function about()
    {
        return view($this->view_about . 'index');
    }

    /**
     * service
     */
    public function service()
    {
        return view($this->view_service . 'index');
    }

    /**
     * detail
     */
    public function detail(string $id)
    {
        return view($this->view_product . 'index');
    }

    /**
     * contact
     */
    public function contact()
    {
        return view($this->view_contact . 'index');
    }

    /**
     * gallery
     */
    public function gallery()
    {
        return view($this->view_gallery . 'index');
    }
}
