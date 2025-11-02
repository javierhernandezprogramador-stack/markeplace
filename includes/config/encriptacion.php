<?php 

function encriptar( $data ) {
    $key = "your-secure-key-32-bytes";
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

    $encriptado = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
    return base64_encode($encriptado . '::' . $iv);
}

function desencriptar( $data ) {
    $key = "your-secure-key-32-bytes";
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

    list($dato, $iv) = explode('::', base64_decode( $data ), 2);
    return openssl_decrypt($dato, 'aes-256-cbc', $key, 0, $iv);
}


//$desencriptado = desencriptar("TG1JKzZkNzVobTJWUTIxUEdxRTJUQT09OjozG8k3YrrKlXNsK3Jg8Oyk");
//echo $desencriptado;