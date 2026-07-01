namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'users' => User::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
        ]);
    }
}