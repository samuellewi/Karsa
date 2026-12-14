
<script>
    (() => {

        const supabaseUrl = @json(config('services.supabase.url'));
        const profileBucket = @json(config('services.supabase.profile_bucket'));

        window.createProjectAvatar = function (
            name,
            avatarPath,
            className
        ) {

            const avatar = document.createElement('div');

            avatar.className = `${className} relative overflow-hidden`;

            avatar.textContent = (name || 'U')
                .charAt(0)
                .toUpperCase();

            if (!avatarPath || !supabaseUrl || !profileBucket) {
                return avatar;
            }

            const encodedPath = avatarPath
                .split('/')
                .map(segment => encodeURIComponent(segment))
                .join('/');

            const avatarUrl =
                supabaseUrl.replace(/\/+$/, '') +
                '/storage/v1/object/public/' +
                encodeURIComponent(profileBucket) +
                '/' +
                encodedPath;

            const image = document.createElement('img');

            image.src = avatarUrl;
            image.alt = '';
            image.className =
                'absolute inset-0 h-full w-full bg-inherit object-cover';

            image.addEventListener('error', function () {
                image.remove();
            });

            avatar.appendChild(image);

            return avatar;
        };

    })();
</script>
