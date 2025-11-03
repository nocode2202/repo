# Minimal Django blog example (single-file illustration, not a full project)
# To implement fully, run:
#   python -m venv .venv && .venv\Scripts\activate
#   pip install django
#   django-admin startproject blogsite
#   cd blogsite && python manage.py startapp posts
# Then add this model and views to the appropriate files as indicated below.

DJANGO_MODELS = r'''
from django.db import models

class Post(models.Model):
    title = models.CharField(max_length=200)
    content = models.TextField()
    created_at = models.DateTimeField(auto_now_add=True)

    def __str__(self):
        return self.title
'''

DJANGO_VIEWS = r'''
from django.shortcuts import render, redirect
from .models import Post

def index(request):
    posts = Post.objects.order_by('-created_at')
    return render(request, 'index.html', { 'posts': posts })

def create(request):
    if request.method == 'POST':
        Post.objects.create(title=request.POST['title'], content=request.POST['content'])
        return redirect('index')
    return render(request, 'create.html')
'''

DJANGO_URLS = r'''
from django.urls import path
from . import views

urlpatterns = [
    path('', views.index, name='index'),
    path('create/', views.create, name='create'),
]
'''

DJANGO_TEMPLATES_INDEX = r'''
<!DOCTYPE html>
<html><body>
  <h1>Django Blog</h1>
  <a href="/create/">New Post</a>
  {% for p in posts %}
    <article>
      <h2>{{ p.title }}</h2>
      <p>{{ p.content }}</p>
      <small>{{ p.created_at }}</small>
    </article>
  {% empty %}
    <p>No posts yet.</p>
  {% endfor %}
</body></html>
'''

DJANGO_TEMPLATES_CREATE = r'''
<!DOCTYPE html>
<html><body>
  <h1>New Post</h1>
  <form method="post">{% csrf_token %}
    <p>Title<br><input name="title" required></p>
    <p>Content<br><textarea name="content" required></textarea></p>
    <button type="submit">Create</button>
  </form>
</body></html>
'''

INSTRUCTIONS = r'''
1) Create project and app as noted at top.
2) Add 'posts' to INSTALLED_APPS in blogsite/settings.py
3) Put models.py content in posts/models.py
4) Put views.py content in posts/views.py
5) Put urls.py content in posts/urls.py and include it from blogsite/urls.py with path('', include('posts.urls'))
6) Create templates posts/templates/index.html and posts/templates/create.html with the template strings above.
7) Run migrations and start server:
   python manage.py makemigrations && python manage.py migrate
   python manage.py runserver
'''

print('This file documents a minimal Django blog structure. See strings above for code.')

"""
Viva Q&A (Django Blog)
1) MVC vs MVT?
   - Django uses Model-View-Template
   - Views handle logic, Templates render
   - Similar roles to MVC
2) Models and migrations?
   - Models define schema
   - makemigrations/migrate manage DB
   - Versioned changes
3) URL routing?
   - urls.py maps paths to views
   - Include app urls from project
   - Named routes for reverse()
4) Templates?
   - HTML with template tags
   - Context variables
   - Auto-escape by default
5) Forms handling?
   - CSRF token in templates
   - POST/redirect pattern
   - Validation via forms.py
6) QuerySet basics?
   - Lazy evaluation
   - Filter/order/limit chains
   - Efficient DB access
7) Static files?
   - STATIC_URL/STATICFILES_DIRS
   - collectstatic for production
   - Use WhiteNoise or server
8) Admin site?
   - Register models in admin
   - Quick CRUD for content
   - Permissions/groups
9) Testing?
   - TestCase for DB isolation
   - Client for request testing
   - Fixtures for data
10) Deployment?
   - WSGI/ASGI server
   - Env config and secrets
   - Database and static setup
"""

"""
Connection/Run Steps (Django Blog)
1) Create virtualenv and install Django:
   - python -m venv .venv && .venv\Scripts\activate
   - pip install django
2) Scaffold project/app:
   - django-admin startproject blogsite
   - cd blogsite && python manage.py startapp posts
3) Add 'posts' to INSTALLED_APPS and wire urls.
4) Add models/views/templates from this file to the right files.
5) Migrate and run:
   - python manage.py makemigrations && python manage.py migrate
   - python manage.py runserver
6) Open http://127.0.0.1:8000/ and test create/list.
"""

