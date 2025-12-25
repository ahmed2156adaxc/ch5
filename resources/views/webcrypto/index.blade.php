<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client-Side WebCrypto Utility</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-4xl w-full mx-auto p-6">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-10">Client-Side Encryption (WebCrypto)</h1>

        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        This utility runs entirely in your browser. Your file and password are <strong>never</strong>
                        sent to the server.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Encryption Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center mb-6">
                    <div class="bg-indigo-100 p-3 rounded-full inline-block mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Encrypt File</h2>
                    <p class="text-gray-500 text-sm mt-1">AES-GCM Client-Side</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select File</label>
                        <input type="file" id="encFile"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" id="encPassword"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <button onclick="encryptFile()" id="encBtn"
                        class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition duration-200">
                        Encrypt & Download
                    </button>
                    <p id="encStatus" class="text-sm text-center text-gray-600 mt-2"></p>
                </div>
            </div>

            <!-- Decryption Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center mb-6">
                    <div class="bg-pink-100 p-3 rounded-full inline-block mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-pink-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Decrypt File</h2>
                    <p class="text-gray-500 text-sm mt-1">AES-GCM Client-Side</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Encrypted File</label>
                        <input type="file" id="decFile"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" id="decPassword"
                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-pink-500 focus:border-pink-500">
                    </div>
                    <button onclick="decryptFile()" id="decBtn"
                        class="w-full bg-pink-600 text-white py-2 px-4 rounded-md hover:bg-pink-700 transition duration-200">
                        Decrypt & Download
                    </button>
                    <p id="decStatus" class="text-sm text-center text-gray-600 mt-2"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const SALT_LEN = 16;
        const IV_LEN = 12;

        async function getKeyMaterial(password) {
            const enc = new TextEncoder();
            return window.crypto.subtle.importKey(
                "raw",
                enc.encode(password),
                { name: "PBKDF2" },
                false,
                ["deriveKey"]
            );
        }

        async function getKey(keyMaterial, salt) {
            return window.crypto.subtle.deriveKey(
                {
                    name: "PBKDF2",
                    salt: salt,
                    iterations: 100000,
                    hash: "SHA-256"
                },
                keyMaterial,
                { name: "AES-GCM", length: 256 },
                false,
                ["encrypt", "decrypt"]
            );
        }

        async function encryptFile() {
            const fileInput = document.getElementById('encFile');
            const passwordInput = document.getElementById('encPassword');
            const status = document.getElementById('encStatus');
            const btn = document.getElementById('encBtn');

            if (!fileInput.files.length || !passwordInput.value) {
                alert('Please select a file and enter a password.');
                return;
            }

            try {
                btn.disabled = true;
                status.textContent = 'Encrypting...';

                const file = fileInput.files[0];
                const password = passwordInput.value;
                const fileData = await file.arrayBuffer();

                const salt = window.crypto.getRandomValues(new Uint8Array(SALT_LEN));
                const iv = window.crypto.getRandomValues(new Uint8Array(IV_LEN));

                const keyMaterial = await getKeyMaterial(password);
                const key = await getKey(keyMaterial, salt);

                const encryptedContent = await window.crypto.subtle.encrypt(
                    { name: "AES-GCM", iv: iv },
                    key,
                    fileData
                );

                // Combine Salt + IV + Encrypted Data
                const combined = new Uint8Array(salt.length + iv.length + encryptedContent.byteLength);
                combined.set(salt, 0);
                combined.set(iv, salt.length);
                combined.set(new Uint8Array(encryptedContent), salt.length + iv.length);

                downloadFile(combined, file.name + '.enc');
                status.textContent = 'Done!';
            } catch (e) {
                console.error(e);
                status.textContent = 'Error during encryption.';
                alert('Encryption failed: ' + e.message);
            } finally {
                btn.disabled = false;
            }
        }

        async function decryptFile() {
            const fileInput = document.getElementById('decFile');
            const passwordInput = document.getElementById('decPassword');
            const status = document.getElementById('decStatus');
            const btn = document.getElementById('decBtn');

            if (!fileInput.files.length || !passwordInput.value) {
                alert('Please select a file and enter a password.');
                return;
            }

            try {
                btn.disabled = true;
                status.textContent = 'Decrypting...';

                const file = fileInput.files[0];
                const password = passwordInput.value;
                const fileData = await file.arrayBuffer();

                if (fileData.byteLength < SALT_LEN + IV_LEN) {
                    throw new Error("File too short to be valid.");
                }

                const salt = new Uint8Array(fileData.slice(0, SALT_LEN));
                const iv = new Uint8Array(fileData.slice(SALT_LEN, SALT_LEN + IV_LEN));
                const encryptedData = fileData.slice(SALT_LEN + IV_LEN);

                const keyMaterial = await getKeyMaterial(password);
                const key = await getKey(keyMaterial, salt);

                const decryptedContent = await window.crypto.subtle.decrypt(
                    { name: "AES-GCM", iv: iv },
                    key,
                    encryptedData
                );

                let originalName = file.name;
                if (originalName.endsWith('.enc')) {
                    originalName = originalName.slice(0, -4);
                } else {
                    originalName = 'decrypted_' + originalName;
                }

                downloadFile(new Uint8Array(decryptedContent), originalName);
                status.textContent = 'Done!';
            } catch (e) {
                console.error(e);
                status.textContent = 'Error: Wrong password or corrupted file.';
                alert('Decryption failed. Please check your password.');
            } finally {
                btn.disabled = false;
            }
        }

        function downloadFile(data, filename) {
            const blob = new Blob([data]);
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    </script>
</body>

</html>