<?php
namespace App\Http\Controllers;

use App\Models;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Item;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

use App\Models\InnerPages;
use App\Models\ExploreTours;
use App\Models\Products;
use App\Models\Blogs;
use App\Models\Enquiries;
use App\Models\Newsletter;
use App\Models\BookingEnquiries;
use Illuminate\Support\Facades\Mail;

class PagesController extends Controller{
	
	private static $InnerPages;
	private static $ExploreTours;
	private static $Products;
	private static $Blogs;
	private static $Enquiries;
	private static $Newsletter;
	private static $BookingEnquiries;
	
	public function __construct(){
		self::$InnerPages = new InnerPages();
		self::$ExploreTours = new ExploreTours();
		self::$Products = new Products();
		self::$Blogs = new Blogs();
		self::$Enquiries = new Enquiries();
		self::$Newsletter = new Newsletter();
		self::$BookingEnquiries = new BookingEnquiries();
    }
    
	public function index(Request $request){
		$exploreData = self::$InnerPages->where('status',1)->where('id',2)->first();
		$tours = self::$ExploreTours->where(array('status' => 1))->orderBy('id', 'ASC')->get();
		$inner_pages = self::$InnerPages->where('status',1)->where('id',12)->first();
		return view('/pages/index',compact('exploreData','tours','inner_pages'));
	}
	public function about(Request $request){
		$inner_pages = self::$InnerPages->where('status',1)->where('id',1)->first();
		return view('/pages/about',compact('inner_pages'));
	}

	public function services(Request $request){
		$inner_pages = self::$InnerPages->where('status',1)->where('id',5)->first();
		return view('/pages/services',compact('inner_pages'));
	}
	public function packages(Request $request){
		$inner_pages = self::$InnerPages->where('status',1)->where('id',6)->first();
		return view('/pages/packages',compact('inner_pages'));
	}
	public function contactus(Request $request){
		$inner_pages = self::$InnerPages->where('status',1)->where('id',7)->first();
		return view('/pages/contactus',compact('inner_pages'));
	}
	public function blog(Request $request){
		$inner_pages = self::$InnerPages->where('status',1)->where('id',4)->first();
		return view('/pages/blog',compact('inner_pages'));
	}
	public function gallery(Request $request){
		$inner_pages = self::$InnerPages->where('status',1)->where('id',3)->first();
		return view('/pages/gallery',compact('inner_pages'));
	}
	public function page(Request $request, $slug){
		$inner_pages = self::$InnerPages->where('status',1)->where('slug',$slug)->first();
		return view('/pages/page',compact('inner_pages'));
	}
	public function blogDetails(Request $request, $slug){
		$details = self::$Blogs->where('status',1)->where('slug',$slug)->first();
		return view('/pages/blog-details',compact('details'));
	}

	public function packageDetail(Request $request, $slug){
		$details = self::$Products->where('status',1)->where('slug',$slug)->first();
		return view('/pages/package-details',compact('details'));
	}
	public function contactsave(Request $request){
		if($request->ajax()){
			$postData = $request->all();
			$msg = '';
			if(isset($postData) && !empty($postData)){
				$validator = Validator::make($request->all(),[
					'name' => 'required',
					'email' => 'required',
					'contact' => 'required',
					'subject' => 'required',
					'message' => 'required',
				],[
					'name.required' => 'Please enter name.',
					'email.required' => 'Please enter email address.',
					'contact.required' => 'Please enter mobile number.',
					'subject.required' => 'Please enter subject.',
					'message.required' => 'Please enter message.',
				]);
				if($validator->fails()){
					$errors = $validator->errors();
					if($errors->first('name')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('name')));die;
					}
					if($errors->first('mobile')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('mobile')));die;
					} 
					if($errors->first('contact')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('contact')));die;
					} 
					if($errors->first('subject')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('subject')));die;
					}
					if($errors->first('message')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('message')));die;
					}                  
				}else{
					try {
						$setData['name'] = $request->name; 
						$setData['email'] = $request->email;
						$setData['subject'] = $request->subject;
						$setData['message'] = $request->message;
						$setData['contact'] = $request->contact;
						
						if($request->email != ''){
							$validator = Validator::make($request->all(), [
								'email' => 'email'
							]);
							if($validator->fails()){
								$errors = $validator->errors();
								return json_encode(array('heading'=>'Error','msg'=>$errors->first('email')));die;
							}else{
								$setData['email'] = $request->email;
							}
						}

						self::$Enquiries->CreateRecord($setData);							
						return json_encode(array('heading'=>'Success','msg'=>'Enquiry has been submitted successfully'));die;
					}
					catch(\Exception $e){
						//echo $e->getMessage();die;
						return json_encode(array('heading'=>'Error','msg'=>'Something went wrong'));die;
					}					
				}					
			}
			exit;
		}				
	}
	public function saveBooking(Request $request){
		if($request->ajax()){
			$postData = $request->all();
			$msg = '';
			if(isset($postData) && !empty($postData)){
				$validator = Validator::make($request->all(),[
					'name' => 'required',
					'email' => 'required',
					'mobile' => 'required',
					'package_id' => 'required',
				],[
					'name.required' => 'Please enter name.',
					'email.required' => 'Please enter email address.',
					'mobile.required' => 'Please enter mobile number.',
					'package_id.required' => 'Please select destination.',
				]);
				if($validator->fails()){
					$errors = $validator->errors();
					if($errors->first('name')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('name')));die;
					}
					if($errors->first('mobile')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('mobile')));die;
					} 
					if($errors->first('mobile')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('mobile')));die;
					} 
					
					if($errors->first('package_id')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('package_id')));die;
					}
					              
				}else{
					try {
						$package = self::$Products->where('status',1)->where('id',$request->package_id)->first();
						if(isset($package->id)){
							$setData['name'] = $request->name; 
							$setData['email'] = $request->email;
							$setData['message'] = $request->message;
							$setData['mobile'] = $request->mobile;
							$setData['package_id'] = $request->package_id;
							$setData['package_name'] = $request->title;
							$setData['number_of_person'] = $request->number_of_person;
							$setData['no_of_days'] = $package->no_of_days;
							$setData['total_person'] = $package->total_person;
							$setData['price'] = $package->price;
							
							if($request->email != ''){
								$validator = Validator::make($request->all(), [
									'email' => 'email'
								]);
								if($validator->fails()){
									$errors = $validator->errors();
									return json_encode(array('heading'=>'Error','msg'=>$errors->first('email')));die;
								}else{
									$setData['email'] = $request->email;
								}
							}

							self::$BookingEnquiries->CreateRecord($setData);							
							return json_encode(array('heading'=>'Success','msg'=>'Enquiry has been submitted successfully'));die;
						}else{
							return json_encode(array('heading'=>'Error','msg'=>"Please select valid destination"));die;
						}
					}
					catch(\Exception $e){
						//echo $e->getMessage();die;
						return json_encode(array('heading'=>'Error','msg'=>'Something went wrong'));die;
					}					
				}					
			}
			exit;
		}				
	}

	public function newsletterSave(Request $request){
		if($request->ajax()){
			$postData = $request->all();
			$msg = '';
			if(isset($postData) && !empty($postData)){
				$validator = Validator::make($request->all(),[
					'email' => 'required',
				],[
					'email.required' => 'Please enter email address.',
				]);
				if($validator->fails()){
					$errors = $validator->errors();
					if($errors->first('email')){
						return json_encode(array('heading'=>'Error','msg'=>$errors->first('email')));die;
					}            
				}else{
					try {
						$setData['email'] = $request->email;						
						if($request->email != ''){
							$validator = Validator::make($request->all(), [
								'email' => 'email'
							]);
							if($validator->fails()){
								$errors = $validator->errors();
								return json_encode(array('heading'=>'Error','msg'=>$errors->first('email')));die;
							}else{
								$setData['email'] = $request->email;
							}
						}

						self::$Newsletter->CreateRecord($setData);							
						return json_encode(array('heading'=>'Success','msg'=>'You email address has been added successfully'));die;
					}
					catch(\Exception $e){
						//echo $e->getMessage();die;
						return json_encode(array('heading'=>'Error','msg'=>'Something went wrong'));die;
					}					
				}					
			}
			exit;
		}				
	}
	
}