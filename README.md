# Web Programming Practicals



## Task-to-File Map (1–40)

1. Basic web page (headings, paragraphs, images, links) → `practicals/01_basic_web_page.html`
2. Portfolio with semantic HTML5 → `practicals/02_portfolio_semantic.html`
3. Product catalog with tables/lists → `practicals/03_product_catalog.html`
4. Contact form with text/radio/checkbox/submit → `practicals/04_contact_form.html`
5. Photo gallery with images → `practicals/05_photo_gallery.html`
6. Internal CSS styled page (About Us) → `practicals/06_about_internal_css.html`
7. CSS properties (color, font-size, margin, padding, border) → `practicals/07_styled_product_card.html`
8. Responsive layout with Grid & Flexbox → `practicals/08_responsive_layout_grid_flex.html`
9. Navbar with hover effects → `practicals/09_navbar_hover.html`
10. Bootstrap responsive login page → `practicals/10_bootstrap_login.html`
11. Bootstrap responsive portfolio grid → `practicals/11_bootstrap_portfolio_grid.html`
12. External CSS typography showcase → `practicals/12_typography_external_css.html` (+ `practicals/styles/typography.css`)
13. CSS hover animation on button → `practicals/13_button_hover_animation.html`
14. Background image styling → `practicals/14_background_image_styling.html`
15. Pricing table with CSS → `practicals/15_pricing_table.html`
16. JS arithmetic calculator → `practicals/16_basic_calculator.html`
17. JS interactivity with events (FAQ) → `practicals/17_faq_interactions.html`
18. BMI calculator with JS → `practicals/18_bmi_calculator.html`
19. Validate email/phone with JS → `practicals/19_form_validation.html`
20. Live clock with JS → `practicals/20_live_clock.html`
21. To‑do list (add/remove/complete) with JS → `practicals/21_todo_app.html`
22. Dynamic DOM add/remove/modify (cart) → `practicals/22_dynamic_dom_cart.html`
23. Registration form validation with JS → `practicals/23_registration_validation.html`
24. Image slideshow with JS → `practicals/24_image_slideshow.html`
25. Dropdown menu (JS + CSS) → `practicals/25_dropdown_menu.html`
26. Bootstrap responsive navbar (collapsible) → `practicals/26_bootstrap_responsive_navbar.html`
27. Bootstrap e‑commerce listing → `practicals/27_bootstrap_ecommerce_page.html`
28. Bootstrap modal popup form → `practicals/28_bootstrap_modal_popup.html`
29. Blog layout with HTML/CSS/Bootstrap → `practicals/29_bootstrap_blog_layout.html`
30. React list (grocery list) → `practicals/30_react_grocery_list.html`
31. React to‑do app → `practicals/31_react_todo_app.html`
32. React contact form with validation → `practicals/32_react_contact_form_validation.html`
33. React weather app (Open‑Meteo API) → `practicals/33_react_weather_app.html`
34. PHP form display (feedback) → `practicals/34_php_form_display.php`
35. PHP + MySQL CRUD (posts) → `practicals/35_php_mysql_crud.php` (+ schema `35_php_mysql_crud.sql`)
36. PHP registration to MySQL → `practicals/36_php_registration_mysql.php` (+ schema `36_php_registration_mysql.sql`)
37. Node.js + Express REST API (products) → `practicals/37_node_express_products_api.js`
38. Node.js + MongoDB (blog backend) → `practicals/38_node_mongodb_blog.js`
39. Django blog (guide) → `practicals/39_django_blog_app.py`
40. Django auth + MySQL (guide) → `practicals/40_django_auth_mysql.py`

## How to Run

Static HTML/CSS/JS
- Double-click `.html` files or open with any browser.

React (30–33)
- Open the `.html` files in a browser; React and Babel are loaded via CDN.

Bootstrap (10–11, 26–29)
- Open the `.html` files; Bootstrap is loaded via CDN.

PHP (34–36)
- Install PHP and MySQL. Create DBs using the provided `.sql` files.
- Start a local PHP server in the project root:
  php -S localhost:8000
- Navigate to `http://localhost:8000/practicals/<file>.php`.

Node.js (37–38)
- Install Node.js, then in the project root:
  npm init -y
  npm i express
  node practicals/37_node_express_products_api.js
- For MongoDB example:
  npm i mongoose
  Ensure MongoDB is running locally, then:
  node practicals/38_node_mongodb_blog.js

Django (39–40)
- The `.py` files include step-by-step instructions and code snippets to set up full Django projects for a blog and auth with MySQL.

Weather API (33)
- Uses Open-Meteo (no key required).

## Notes
- Filenames match each task number and description succinctly.
- You can copy any snippet into your own project structure if needed.


