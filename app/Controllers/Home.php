<?php

namespace App\Controllers;
use App\models\SMS;
class Home extends BaseController
{
    public function index(): string
    {
        return view('numero/index');
    }
    public function enviarsms(){
        $numero = $this->request->getPost('numero');
        $mensaje = $this->request->getPost('mensaje');

        $sms=new SMS();
        if($sms->sendSMS($mensaje,$numero)){
        echo "Se envio correctamente";
        }


        //echo "error:" . $array["message"];
        //echo "uniqueid:" . $array["uniqueid"];
        return redirect()->to('/');
    }
}
