<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SignatureController extends Controller
{
    public function index()
    {
        return view('signature.index');
    }

    public function sign(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'private_key' => 'required|file',
            'password' => 'nullable|string',
        ]);

        $fileContent = file_get_contents($request->file('file')->getRealPath());
        $privateKeyContent = file_get_contents($request->file('private_key')->getRealPath());
        $password = $request->input('password');

        // Load private key
        $privateKey = openssl_pkey_get_private($privateKeyContent, $password);

        if (!$privateKey) {
            return back()->withErrors(['private_key' => 'Invalid private key or password.']);
        }

        // Generate signature
        $signature = '';
        if (!openssl_sign($fileContent, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            return back()->withErrors(['general' => 'Signing failed.']);
        }

        // Return signature file
        $signatureBase64 = base64_encode($signature);
        $filename = $request->file('file')->getClientOriginalName() . '.sig';

        return response()->streamDownload(function () use ($signatureBase64) {
            echo $signatureBase64;
        }, $filename);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'public_key' => 'required|file',
            'signature_file' => 'required|file',
        ]);

        $fileContent = file_get_contents($request->file('file')->getRealPath());
        $publicKeyContent = file_get_contents($request->file('public_key')->getRealPath());
        $signatureContent = file_get_contents($request->file('signature_file')->getRealPath());

        // Decode signature if we stored it as base64
        $signature = base64_decode($signatureContent);

        // Load public key
        $publicKey = openssl_pkey_get_public($publicKeyContent);

        if (!$publicKey) {
            return back()->withErrors(['public_key' => 'Invalid public key.']);
        }

        // Verify
        $result = openssl_verify($fileContent, $signature, $publicKey, OPENSSL_ALGO_SHA256);

        if ($result === 1) {
            return back()->with('success', 'Signature is VALID. The file has not been tampered with.');
        } elseif ($result === 0) {
            return back()->withErrors(['verification' => 'Signature is INVALID. The file may have been modified or signed with a different key.']);
        } else {
            return back()->withErrors(['verification' => 'Verification error occurred.']);
        }
    }
}
