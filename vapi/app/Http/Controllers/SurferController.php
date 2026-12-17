<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SurferController extends Controller
{
    public function show(Request $request)
    {
        if($request->input('url')=="")
        {
            return response(json_encode(array("success"=>"false","cause"=>"url param not set")), 403)
            ->header('Content-Type', 'application/json');
        }

        $url = $request->input('url');

        // SSRF Fix: The original Check only string-matched "127.0.0.1" and
        // "localhost", which misses 169.254.169.254 [The GCP/AWS Metadata
        // Service], [::1], 0.0.0.0, Decimal/Octal/Hex IP Encodings, and any
        // internal RFC1918 Address. Instead: Parse the URL, resolve the Host,
        // and reject anything that is not a public, routable Address...
        $parts = parse_url($url);
        if(!$parts || empty($parts['host']) || empty($parts['scheme']) || !in_array($parts['scheme'], ['http','https']))
        {
            return response(json_encode(array("success"=>"false","msg"=>"Invalid URL")), 400)
            ->header('Content-Type', 'application/json');
        }

        $host = $parts['host'];
        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);

        // Blocks Loopback, Link-Local [Including the 169.254.169.254 Metadata
        // Endpoint], Private [RFC1918] and Reserved Ranges in one Go...
        if(!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE))
        {
            return response(json_encode(array("success"=>"false","msg"=>"Whoa!!! Not Allowed!!")), 403)
            ->header('Content-Type', 'application/json');
        }

        $data = file_get_contents($url);
        return response(json_encode(array("success"=>"true","data"=>base64_encode($data))), 200)
        ->header('Content-Type', 'application/json');
    }
}
