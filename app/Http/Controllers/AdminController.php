<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', ['logs' => AuditLog::with('user')->orderByDesc('id_log')->paginate(30)]);
    }
}
