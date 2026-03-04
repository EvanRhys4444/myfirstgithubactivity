<?php
namespace App\Controllers;
use CodeIgniter\Controller;

class Feedback extends Controller
{
  public function index()
    {
        return view('feedback');
    }
    public function submit()
    {
        helper(['form']);

        $rules = [
            'name' => 'required',
            'message' => 'required'
        ];

        if (! $this->validate($rules)) {

            return view('feedback', [
                'validation' => $this->validator
            ]);
        }

        return redirect()->to('/feedback')
                         ->with('success', 'Feedback submitted successfully!');
    }
}