# Minimal Django auth with MySQL configuration (guide-style with code snippets)

SETTINGS_DB_MYSQL = r'''
# settings.py
DATABASES = {
    'default': {
        'ENGINE': 'django.db.backends.mysql',
        'NAME': 'wp_prac_auth',
        'USER': 'root',
        'PASSWORD': '',
        'HOST': 'localhost',
        'PORT': '3306',
        'OPTIONS': {
            'init_command': "SET sql_mode='STRICT_TRANS_TABLES'"
        }
    }
}
'''

URLS = r'''
# urls.py
from django.contrib import admin
from django.urls import path
from django.contrib.auth import views as auth_views
from users import views as user_views

urlpatterns = [
    path('admin/', admin.site.urls),
    path('login/', auth_views.LoginView.as_view(template_name='login.html'), name='login'),
    path('logout/', auth_views.LogoutView.as_view(), name='logout'),
    path('register/', user_views.register, name='register'),
    path('protected/', user_views.protected, name='protected'),
]
'''

USERS_VIEWS = r'''
# users/views.py
from django.contrib.auth import login
from django.contrib.auth.decorators import login_required
from django.contrib.auth.forms import UserCreationForm
from django.shortcuts import render, redirect

def register(request):
    if request.method == 'POST':
        form = UserCreationForm(request.POST)
        if form.is_valid():
            user = form.save()
            login(request, user)
            return redirect('protected')
    else:
        form = UserCreationForm()
    return render(request, 'register.html', {'form': form})

@login_required
def protected(request):
    return render(request, 'protected.html')
'''

TEMPLATES = r'''
<!-- templates/login.html -->
<form method="post">{% csrf_token %}
  {{ form.as_p }}
  <button type="submit">Login</button>
</form>

<!-- templates/register.html -->
<form method="post">{% csrf_token %}
  {{ form.as_p }}
  <button type="submit">Register</button>
</form>

<!-- templates/protected.html -->
<h1>Welcome, {{ request.user.username }}</h1>
<a href="/logout/">Logout</a>
'''

GUIDE = r'''
Steps:
1) pip install django mysqlclient
2) django-admin startproject authsite && cd authsite && python manage.py startapp users
3) Configure DATABASES in settings.py using SETTINGS_DB_MYSQL above.
4) Add 'users' to INSTALLED_APPS; set LOGIN_URL = '/login/' and LOGIN_REDIRECT_URL = '/protected/'
5) Wire urls.py using URLS above; create users/views.py using USERS_VIEWS; create templates.
6) python manage.py migrate && python manage.py runserver
'''

print('See code strings for MySQL settings, URLs, views, and templates.')

"""
Viva Q&A (Django Auth + MySQL)
1) Built-in auth features?
   - User model, login/logout
   - Permissions/groups
   - Password hashing
2) UserCreationForm?
   - Validates username/password
   - Creates user securely
   - Extend for extra fields
3) Login required?
   - @login_required decorator
   - LOGIN_URL & redirects
   - Protects views
4) Session management?
   - Cookie-based session id
   - Server-side session store
   - Regenerate on login
5) Password security?
   - PBKDF2 by default
   - Pluggable hashers
   - password_validation rules
6) MySQL config?
   - ENGINE, NAME, USER, PASSWORD
   - Collation/charset utf8mb4
   - Pooling via DB driver
7) CSRF in Django?
   - {% csrf_token %} in forms
   - Middleware enforcement
   - 403 on invalid
8) Templates for auth?
   - login/register/protected
   - Use Django forms rendering
   - Show errors nicely
9) Deployment settings?
   - SECRET_KEY in env
   - DEBUG False in prod
   - ALLOWED_HOSTS set
10) Testing auth?
   - Client login() helper
   - Test redirects/permissions
   - Use TestCase fixtures
"""

"""
Connection/Run Steps (Django Auth + MySQL)
1) Install MySQL server and client; create DB 'wp_prac_auth' (utf8mb4).
2) Python setup:
   - python -m venv .venv && .venv\Scripts\activate
   - pip install django mysqlclient
3) Scaffold project/app:
   - django-admin startproject authsite && cd authsite
   - python manage.py startapp users
4) Configure settings.py:
   - Paste DATABASES from this file (ENGINE mysql, NAME wp_prac_auth)
   - Add LOGIN_URL/LOGIN_REDIRECT_URL and add 'users' to INSTALLED_APPS
5) Wire urls.py and users/views.py using code strings above.
6) Create templates: login.html, register.html, protected.html
7) Run migrations and server:
   - python manage.py migrate
   - python manage.py runserver
8) Test:
   - Register at /register/, then access /protected/
"""

