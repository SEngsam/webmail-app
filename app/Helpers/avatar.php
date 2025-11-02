<?php

use Laravolt\Avatar\Avatar;

if (! function_exists('generate_avatar')) {
    /**
     * Generate an avatar image and return its URL.
     *
     * @param string $email
     * @param string|null $name
     * @return string URL Image
     */
    function generate_avatar($email, $name = null)
    {
        $name = $name ?? explode('@', $email)[0];
        $hash = md5($email);  
        $filePath = 'avatars/' . $hash . '.png';

        if (! file_exists(public_path($filePath))) {
            $avatar = new Avatar();

            $bgColor = '#' . substr($hash, 0, 6);  

            $avatar->create($name)
                   ->setBackground($bgColor)
                   ->setForeground('#ffffff')  
                   ->save(public_path($filePath));
        }

        return asset($filePath);
    }
}
