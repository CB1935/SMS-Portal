<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        return view('customer.createPage.index');
    }
    public function create()
    {
        return view('customer.createPage.create');
    }
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|unique:pages,name',
            'title' => 'required|unique:pages,title',
            'description' => 'required',
            'status'=>'required|in:published,unpublished',
            'position'=>'required|in:header,footer',
        ]);
        // $request['url']=Str::slug($request->title , '-');

        // auth()->user()->pages()->create($request->all());

        $new_page = new Page();
        $new_page->name = $request->name;
        $new_page->title = $request->title;
        $new_page->description = $request->description;
        $new_page->status = $request->status;
        $new_page->position = $request->position;
        $new_page->url = Str::slug($request->title , '-');
        $new_page->customer_id = auth('customer')->user()->id;
        $new_page->added_by = 'reseller';
        $new_page->save();

        cache()->forget('pages');

        return back()->with('success', 'Page successfully created');
    }
    public function show(){
        $pages = Page::select(['id','name','title','description','status','position'])->where('added_by','reseller')->where('customer_id',auth('customer')->user()->id);
        return datatables()->of($pages)
            ->addColumn('action',function($q){
                return "<a class='btn btn-sm btn-info' href='".route('customer.page.edit',[$q->id])."'>Edit</a> &nbsp; &nbsp;".
                    '<button class="btn btn-sm btn-danger" data-message="Are you sure you want to delete this number?"
                                        data-action='.route('customer.page.destroy',[$q]).'
                                        data-input={"_method":"delete"}
                                        data-toggle="modal" data-target="#modal-confirm">Delete</button>' ;
            })
            ->rawColumns(['action'])
            ->toJson();
    }
    public function edit(Page $page){
        $data['page']=$page;
        return view('customer.createPage.edit',$data);
    }

    public function update(Page $page,Request $request){

        $request->validate([
            'name' => 'required|unique:pages,name,'. $page->id,
            'title' => 'required|unique:pages,title,'. $page->id,
            'description' => 'required',
            'status'=>'required|in:published,unpublished',
            'position'=>'required|in:header,footer',
        ]);
        $request['url']=Str::slug($request->title , '-');

        $page->update($request->all());
        cache()->forget('pages');
        return back()->with('success','Page successfully updated');
    }
    public function destroy(Page $page){
        $page->delete();
        return back()->with('success','Page successfully deleted');
    }

}
