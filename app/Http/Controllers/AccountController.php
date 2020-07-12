<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use App\User;
use Validator;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){

        $this->middleware('auth');
    }

    public function index()
    {
        return view('user.settings');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function contactUpdate(Request $request){
         
        $this->validate($request, [
            'name'=> 'required',
            'email'=> 'required',
            // 'avatar'=> 'required'
        ]);

        //   $filenameWithExt =  $request->file('avatar')->getClientOriginalName();
        // //Get file name with extension
            
    
        //     //Get just the file name without extension
        //     $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            
        //     //the below gets the file path or extension after making a request from post_image
        //     $extension =  $request->file('avatar')->getClientOriginalExtension();
                
        //     //Note that you make a $request to get the file name with extension and also just the extension
        //     //this variables stores the details of the image that will be stored in the database
        //     $filenameTostore = $filename."_" .time().".".$extension; 
    
        //     $request->file('avatar')->storeAs('public/upload', $filenameTostore);
    

        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->avatar = $filenameTostore;

        $user->save();

        \Session::flash('success','Details has been Updated');
        return redirect()->back();

    }

    public function updateSec(Request $request){

       $validator = Validator::make($request->all(), $this->rules(), $this->messages());

   
       if($validator->fails())
        {
          return response()->json([

            'type' => 'error', 
            'message' => $validator->messages()->all()

          ],422);
        }


        if(!(Hash::check($request->current, Auth::user()->password))) {
            // The passwords matches
            return response()->json([
              
              "type" => "error",
              "message" => ["Your current password does not matches with your old password"]

            ],422);

        }


        
        $user = User::find(Auth::user()->id);

        $user->password = \Hash::make($request->password);

        $user->save();
        
       
        return response()->json([
           
          'type' => 'success', 

          'message' => ["Password has been updated"]
         

        ],200);

    }

    
    public function rules(){
        
        
        return [
            'current' =>'required',
            'password' => 'required|min:6|max:40',
            'password_confirmation' => 'required|same:password|min:6|max:40'
            
        ];

    }


    public function messages()
    {
        return [
            'email.required' => 'Email is required!',

            'password_confirmation.same' => 'Password field not matched with the confirmation field!'

        ];
    } 


    
}
