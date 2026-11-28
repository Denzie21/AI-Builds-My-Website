<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebsiteInquiryController extends Controller {
 public function store(Request $request,string $slug) {
  $project=DB::table('website_projects')->where('slug',$slug)->whereNotNull('published_at')->whereNotNull('published')->first();
  abort_unless($project,404);
  $data=$request->validate([
   'name'=>'required|string|max:120',
   'email'=>'required|email|max:254',
   'message'=>'required|string|max:2000',
   'consent'=>'accepted',
  ]);
  DB::table('website_inquiries')->insert([
   'website_project_id'=>$project->id,
   'name'=>$data['name'],'email'=>$data['email'],'message'=>$data['message'],
   'created_at'=>now(),'updated_at'=>now(),
  ]);
  return redirect(route('public.site',$slug).'#inquiry')->with('inquiry_success','Your message was saved. Thank you for getting in touch.');
 }
 public function index(int $id) {
  $project=DB::table('website_projects')->where('id',$id)->where('user_id',Auth::id())->first();
  abort_unless($project,404);
  $inquiries=DB::table('website_inquiries')->where('website_project_id',$id)->orderByDesc('id')->paginate(20);
  return response()->view('inquiries',compact('project','inquiries'))->header('Cache-Control','private, no-store');
 }
}
