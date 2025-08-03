<?php
echo password_verify('admin123', '$2y$10$6U7ILkpm5skFeOKhR9yqHeZ2VLIl/xdf8rNZTQKC9XqZRcZItuIGa')
    ? 'OK' : 'NOPE';


