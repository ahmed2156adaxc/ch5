<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EncryptionController extends Controller
{
    public function index()
    {
        return view('encryption.index');
    }

    public function encrypt(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'password' => 'required|string',
        ]);

        $file = $request->file('file');
        $content = file_get_contents($file->getRealPath());
        $password = $request->input('password');

        // Generate a valid 256-bit key from the password
        $key = hash('sha256', $password, true);
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

        // Encrypt the content
        $encryptedContent = openssl_encrypt($content, 'aes-256-cbc', $key, 0, $iv);

        // Combine IV and encrypted content for storage
        $output = base64_encode($iv . $encryptedContent);

        $filename = $file->getClientOriginalName() . '.enc';

        return response()->streamDownload(function () use ($output) {
            echo $output;
        }, $filename);
    }

    public function decrypt(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'password' => 'required|string',
        ]);

        $file = $request->file('file');
        $content = file_get_contents($file->getRealPath());
        $password = $request->input('password');

        // Generate the key
        $key = hash('sha256', $password, true);

        // Decode the content to get IV + Ciphertext
        $data = base64_decode($content);
        $ivLength = openssl_cipher_iv_length('aes-256-cbc');

        if (strlen($data) < $ivLength) {
            return back()->withErrors(['file' => 'Invalid file format.']);
        }

        $iv = substr($data, 0, $ivLength);
        $encryptedContent = substr($data, $ivLength);

        // Decrypt
        $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $key, 0, $iv);

        if ($decryptedContent === false) {
            return back()->withErrors(['password' => 'Decryption failed. Wrong password or corrupted file.']);
        }

        // Try to determine original filename - for now just strip .enc if present
        $originalName = $file->getClientOriginalName();
        $filename = Str::endsWith($originalName, '.enc')
            ? substr($originalName, 0, -4)
            : 'decrypted_' . $originalName;

        return response()->streamDownload(function () use ($decryptedContent) {
            echo $decryptedContent;
        }, $filename);
    }
}
