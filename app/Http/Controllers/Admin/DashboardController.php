<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        /* Counts */
        $response['count_news'] = News::count();
        $response['count_user'] = User::count();

       

        //Logger
        $this->Logger->log('info', 'Entrou no Painel Administrativo');

        return view('admin.home.index', $response);
    }
}
