<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\UserController;
use App\Repositories\User\UserRepositoryInterface;



class UserController extends Controller
{
     protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function index()
    {
        $users =$this->userRepository->index();

        // $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request)
    {

        $validatedData = $request->validated();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(public_path('userImages'), $imageName);

            $validatedData = array_merge($validatedData, ['image' => $imageName]);
        }

        $validatedData['status'] = $request->has('status') ? true : false;


        User::create($validatedData);

        return redirect()->route('users.index');

    }

    public function show($id)
    {
        $user = user::findOrFail($id);
        return view('users.show', compact('user'));
    }


    public function edit($id)
    {
        $user = user::find($id);
        return view('users.edit', compact('user'));
    }


   public function update(UserRequest $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('users.index');
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'address'  => 'required|string',
            'phone'    => 'required|string|max:20',
            'gender'   => 'required|string|in:male,female,other',
            'status'   => 'nullable',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('image')) {
            if ($user->image && file_exists(public_path('userImages/' . $user->image))) {
                unlink(public_path('userImages/' . $user->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('userImages'), $imageName);
            $data['image'] = $imageName;
        }

        $data['status'] = $request->has('status') ? true : false;

        $user->update($data);
        return redirect()->route('users.index');
    }


        public function delete($id){
            $user=User::find($id);
            $user->delete();

            return redirect()->route('users.index');
        }

}
