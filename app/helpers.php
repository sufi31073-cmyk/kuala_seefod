<?php

if (!function_exists('getSmartMenuImage')) {
    function getSmartMenuImage($name, $image = null)
    {
        if (!empty($image)) {
            $image = trim($image);
            if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
                return $image;
            }
            if (str_starts_with($image, 'uploads/')) {
                return asset($image);
            }
            if (str_starts_with($image, 'storage/')) {
                return asset($image);
            }
            if (str_starts_with($image, '/uploads/') || str_starts_with($image, '/storage/')) {
                return asset(ltrim($image, '/'));
            }

            // If path does not have prefix but file exists in uploads or storage
            if (file_exists(public_path('uploads/menu/' . $image))) {
                return asset('uploads/menu/' . $image);
            }
            if (file_exists(public_path('uploads/' . $image))) {
                return asset('uploads/' . $image);
            }
            if (file_exists(public_path('storage/' . $image))) {
                return asset('storage/' . $image);
            }

            return asset($image);
        }

        $n = strtolower($name ?? '');
        if (str_contains($n, 'ayam')) {
            return 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&q=80';
        }
        if (str_contains($n, 'kepiting') || str_contains($n, 'soka')) {
            return 'https://images.unsplash.com/photo-1553621042-f6e147245754?w=600&q=80';
        }
        if (str_contains($n, 'cumi')) {
            return 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=600&q=80';
        }
        if (str_contains($n, 'udang') || str_contains($n, 'lobster')) {
            return 'https://images.unsplash.com/photo-1565680018434-b513d5e5fd47?w=600&q=80';
        }
        if (str_contains($n, 'ikan') || str_contains($n, 'gurame')) {
            return 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=600&q=80';
        }
        if (str_contains($n, 'kerang')) {
            return 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?w=600&q=80';
        }
        if (str_contains($n, 'teh')) {
            return 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&q=80';
        }
        if (str_contains($n, 'jeruk')) {
            return 'https://images.unsplash.com/photo-1613478223719-2ab802602423?w=600&q=80';
        }
        if (str_contains($n, 'kelapa')) {
            return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=600&q=80';
        }
        if (str_contains($n, 'kopi')) {
            return 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600&q=80';
        }
        if (str_contains($n, 'jus')) {
            return 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=600&q=80';
        }
        if (str_contains($n, 'paket') || str_contains($n, 'hemat') || str_contains($n, 'heboh')) {
            return 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&q=80';
        }
        if (str_contains($n, 'nasi') || str_contains($n, 'kangkung') || str_contains($n, 'otak') || str_contains($n, 'kentang') || str_contains($n, 'sayur') || str_contains($n, 'sop')) {
            return 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80';
        }

        return 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=600&q=80';
    }
}
