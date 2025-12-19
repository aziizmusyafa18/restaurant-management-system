<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('customer.home');
    }

    public function menu(Request $request)
    {
        $categories = Category::where('is_active', true)->withCount('menus')->get();

        $query = Menu::with('category')->where('is_available', true);

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menus = $query->get();

        return view('customer.menu', compact('categories', 'menus'));
    }

    public function selectTable()
    {
        $tables = Table::where('status', 'available')->get();
        return view('customer.select-table', compact('tables'));
    }
}
