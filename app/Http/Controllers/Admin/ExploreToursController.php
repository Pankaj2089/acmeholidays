<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
 
use App\Models\ExploreTours;
use App\RouteHelper;
use App\Models\TokenHelper;
use App\Models\Responses;
use ReallySimpleJWT\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Languages;
use Session;
use Validator;
use Mail;
use URL;
use Cookie;
use Illuminate\Validation\Rule;

class ExploreToursController extends Controller {
	
    private static $ExploreTours;
    private static $TokenHelper;
    public function __construct(){
        self::$ExploreTours = new ExploreTours();
        self::$TokenHelper = new TokenHelper();
    }
    #admin dashboard page
    public function getList(Request $request){
        if (!$request->session()->has('admin_email')){
            return redirect('/admin/');
        }
        return view('/admin/explore_tours/index');
    }
    public function listPaginate(Request $request){
        if (!$request->session()->has('admin_email')){
            return redirect('/admin/');
        }
        $query = self::$ExploreTours->where('status', '!=', 3);
        if ($request->input('title') && $request->input('title') != ""){
            $title = $request->input('title');
            $query->where('title', 'like', '%' . $title . '%');
        }
        $records = $query->orderBy('id', 'DESC')->simplePaginate(20);
        return view('/admin/explore_tours/paginate', compact('records'));
    }
    #add new Service Type
    public function addPage(Request $request){
        if (!$request->session()->has('admin_email')){
            return redirect('/admin/');
        }
        if ($request->input()){
            $validator = Validator::make($request->all(), [
				'title' => 'required', 
			], [
				'title.required' => 'Please enter title.', 
			]);
            if ($validator->fails()){
                $errors = $validator->errors();
                if ($errors->first('title')){
                    return json_encode(array('heading' => 'Error', 'msg' => $errors->first('title')));
                    die;
                }
            } else {
                if (isset($request->image) && $request->image->extension() != ""){
                    $validator = Validator::make($request->all(), ['image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:20480']);
                    if ($validator->fails()){
                        $errors = $validator->errors();
                        return json_encode(array('heading' => 'Error', 'msg' => $errors->first('image')));
                        die;
                    } else {
                        $actual_image_name = strtolower(sha1(str_shuffle(microtime(true) . mt_rand(100001, 999999)) . uniqid(mt_rand() . true) . $request->file('image')) . '.' . $request->image->extension());
                        $destination = base_path() . '/public/img/explore_tours/';
                        $request->image->move($destination, $actual_image_name);
                        $setData['image'] = $actual_image_name;
                    }
                }
                $setData['title'] = $request->input('title');
                $setData['slug'] = Str::slug($request->input('title'));
                $record = self::$ExploreTours->CreateRecord($setData);
                echo json_encode(array('heading' => 'Success', 'msg' => 'Explore tour added successfully'));
                die;
            }
        }
        return view('/admin/explore_tours/add-page');
    }
    #edit Service Type
    public function editPage(Request $request, $row_id){
        $RowID = base64_decode($row_id);
        if (!$request->session()->has('admin_email')){
            return redirect('/admin/');
        }
        $rowData = self::$ExploreTours->where(array('id' => $RowID))->first();
        if ($request->input()){
            $validator = Validator::make($request->all(), [
				'title' => 'required', 
			], [
				'title.required' => 'Please enter title.', 
			]);
            if ($validator->fails()){
                $errors = $validator->errors();
                if ($errors->first('title')){
                    return json_encode(array('heading' => 'Error', 'msg' => $errors->first('title')));
                    die;
                }
                if ($errors->first('description')){
                    return json_encode(array('heading' => 'Error', 'msg' => $errors->first('description')));
                    die;
                }
            } else {
                if (isset($request->image) && $request->image->extension() != ""){
                    $validator = Validator::make($request->all(), ['image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:20480']);
                    if ($validator->fails()){
                        $errors = $validator->errors();
                        return json_encode(array('heading' => 'Error', 'msg' => $errors->first('image')));
                        die;
                    } else {
                        $actual_image_name = strtolower(sha1(str_shuffle(microtime(true) . mt_rand(100001, 999999)) . uniqid(mt_rand() . true) . $request->file('image')) . '.' . $request->image->extension());
                        $destination = base_path() . '/public/img/explore_tours/';
                        $request->image->move($destination, $actual_image_name);
                        $setData['image'] = $actual_image_name;
                        if ($rowData->image != ""){
                            if (file_exists($destination . $rowData->image)){
                                unlink($destination . $rowData->image);
                            }
                        }
                    }
                }
                $setData['id'] = $RowID;
                $setData['title'] = $request->input('title');
                $setData['slug'] = Str::slug($request->input('title'));
                self::$ExploreTours->UpdateRecord($setData);
            }
            echo json_encode(array('heading' => 'Success', 'msg' => 'Explore tour updated successfully'));
            die;
        }
        if (isset($rowData->id)){
            return view('/admin/explore_tours/edit-page', compact('rowData', 'row_id'));
        } else {
            return redirect('/admin/explore-tours');
        }
    }
	
}