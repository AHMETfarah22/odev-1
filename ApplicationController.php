<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;

class ApplicationController extends Controller
{

    public function index()
    {
        $departments = [
            'Bilgisayar Teknolojileri',
            'Makine',
            'Tasarım',
            'Tekstil',
            'Gıda'
        ];

        return view('apply', compact('departments'));
    }

    /**
     * Başvuru formunu kaydet
     */

    public function store(Request $request)
    {

        $request->validate([
            'first_name'     => 'required|max:50',
            'last_name'      => 'required|max:50',
            'email'          => 'required|email',
            'phone'          => 'nullable|max:20',
            'department'     => 'required',
            'position'       => 'required|max:100',
            'dob'            => 'required|date',
            'gender'         => 'required',
            'marital_status' => 'required',
            'education'      => 'required',
            'experience'     => 'required',
            'skills'         => 'required',
            'language'       => 'required',
            'linkedin'       => 'nullable|url',
            'github'         => 'nullable|url',
            'address'        => 'required|max:255',
            'city'           => 'required|max:50',
            'country'        => 'required|max:50',
            // Genişletmek için örnek alanlar
            'certifications' => 'nullable|max:255',
            'hobbies'        => 'nullable|max:255',
            'references'     => 'nullable|max:255',
            'portfolio'      => 'nullable|url',
            'expectation'    => 'nullable|max:255',
            'salary'         => 'nullable|numeric',
            'availability'   => 'nullable|date',
            'emergency_contact_name'  => 'nullable|max:50',
            'emergency_contact_phone' => 'nullable|max:20',
            'driving_license'         => 'nullable|in:Var,Yok',
            'relocation_willingness'  => 'nullable|in:Evet,Hayır',
            'additional_info'         => 'nullable|max:500',
        ]);
        
        return back()->with('success', 'Başvurunuz başarıyla gönderildi!');
    }
}
