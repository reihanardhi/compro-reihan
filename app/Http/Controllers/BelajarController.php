<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BelajarController extends Controller
{
    //oop : object oriented programming
    // properties
    // public $name;
    // private $name;
    // static $name;

    public function index(){
       return "Hallo saya dengan belajar Laravel"; 
    }

    public function create(){
        return view('create');
    }

    public function tambah(){
        return view('tambah');
    }

    public function kurang(){
        return view('kurang');
    }

    public function bagi(){
        return view('bagi');
    }

    public function kali(){
        return view('kali');
    }

    public function tambahAction(Request $request){
        $angka1 = $request->angka1;
        $angka2 = $request->post('angka2');

        $jumlah = $angka1 + $angka2;
        return view('tambah', compact('jumlah'));
    }

    public function kurangAction(request $request){
        $angka1 = $request->angka1;
        $angka2 = $request->post('angka2');

        $hasil = $angka1 - $angka2;
        return view('kurang', compact('hasil'));
    }

    public function bagiAction(request $request){
        $angka1 = $request->angka1;
        $angka2 = $request->post('angka2');

        $hasil = $angka1 / $angka2;
        return view('bagi', compact('hasil'));
    }

    public function kaliAction(request $request){
        $angka1 = $request->angka1;
        $angka2 = $request->post('angka2');

        $hasil = $angka1 * $angka2;
        return view('kali', compact('hasil'));
    }
}
