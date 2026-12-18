<script src="{{ asset($src) }}?v={{ is_file(public_path($src)) ? filemtime(public_path($src)) : 1 }}"></script>
