# TODO: Split home.blade.php into template sections

- [ ] Extract HTML head, styles, and header section into `resources/views/template/header.blade.php`
- [ ] Extract navigation bar into `resources/views/template/navbar.blade.php`
- [ ] Extract main content (hero, categories, products, cart, checkout, success) into `resources/views/template/content.blade.php`
- [ ] Update `resources/views/template/sidebar.blade.php` (placeholder)
- [ ] Extract footer into `resources/views/template/footer.blade.php`
- [ ] Update `resources/views/template/home.blade.php` to use @include directives
- [ ] Configure `app/Http/Controllers/HomeController.php` to return view('template.home')
- [ ] Update `routes/web.php` to use HomeController
