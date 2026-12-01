<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Database;
use App\Models\Website;

class WebsiteController extends Controller
{
    public function index()
    {
        $data = Website::where('userId', 1)->get();
        return view('websites.index', compact('data'));
    }

    public function addWebsite(Request $request){
        $userId = 1;
        $validation = $request->validate(
            [
                "name"=> 'required',
                "url"=> 'required|url'
            ]
        );

        $status = Website::create([
            'name'=>$request->name,
            'url'=>$request->url,
            'userId'=>$userId
        ]);

        return redirect('websites')->with('success', 'Website added successfully');
    }

    public function deleteWebsite($id){
        $website = Website::where('id',$id)->first();
        if($website){
            $website->delete();
            return redirect('websites')->with('success', 'Website deleted successfully');
        }else{
            return redirect('websites')->with('error', 'Website not found');
        }
    }

    public function show($id)
    {
        $website = Website::find($id);
        if ($website) {
            // echo "<pre>";print_r($website);
            return view('websites.report', compact('website'));
        } else {
            return redirect('websites')->with('error', 'Website not found');
        }
    }
}
