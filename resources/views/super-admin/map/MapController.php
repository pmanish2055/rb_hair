namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;

class MapController extends Controller
{
    public function showMap()
    {
        return view('map');
    }
}
