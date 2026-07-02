# نظام إدارة الجامعات الإلكترونية (دورات، مقررات، ترقيم)
==========================

### Overview & Project Purpose

نظام إدارة الجامعات الإلكترونية (دورات، مقررات، ترقيم) هو مشروع تطبيقي يهدف إلى تسهيل إدارة الجامعات الإلكترونية من خلال توفير نظام إدارة دورات، مقررات، وترقيم. يهدف المشروع إلى توفير تجربة إدارية أفضل للجامعات، وتحسين كفاءة الإدارة، وتوفير بيانات إدارية دقيقة.

### Project Structure Mapping


.
├── docker-compose.yml
├── .env
├── src
│   ├── app
│   │   ├── __init__.py
│   │   ├── models
│   │   │   ├── __init__.py
│   │   │   ├── course.py
│   │   │   ├── curriculum.py
│   │   │   └── student.py
│   │   ├── routes
│   │   │   ├── __init__.py
│   │   │   ├── course_routes.py
│   │   │   ├── curriculum_routes.py
│   │   │   └── student_routes.py
│   │   ├── __init__.py
│   ├── requirements.txt
│   └── run.py


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. **تثبيت الحاجيات**:
   bash
pip install -r requirements.txt

2. **تكوين البيئة**:
   bash
cp .env.example .env

   ثم تعديل البيانات في الملف `.env` حسب الحاجة.
3. **تشغيل النظام**:
   bash
docker-compose up

   سيتم تشغيل النظام وتحميل البيانات في قاعدة البيانات.
4. **تجربة النظام**:
   يمكنك تجربة النظام عن طريق زيارة `http://localhost:5000` في متصفحك.

### Listing of Modules, Tables, and Roles

#### Modules

*   **دورات**:
    *   **Course**: يحتوي على معلومات الدورة، مثل اسم الدورة، ووصف الدورة، وعدد الساعات.
*   **مقررات**:
    *   **Curriculum**: يحتوي على معلومات المقرر، مثل اسم المقرر، ووصف المقرر، وعدد الساعات.
*   **طلاب**:
    *   **Student**: يحتوي على معلومات الطالب، مثل اسم الطالب، واسم العائلة، ومرحلة الطالب.

#### Tables

*   **courses**:
    *   **id** (الرقم التعريفي)
    *   **name** (اسم الدورة)
    *   **description** (وصف الدورة)
    *   **hours** (عدد الساعات)
*   **curricula**:
    *   **id** (الرقم التعريفي)
    *   **name** (اسم المقرر)
    *   **description** (وصف المقرر)
    *   **hours** (عدد الساعات)
*   **students**:
    *   **id** (الرقم التعريفي)
    *   **name** (اسم الطالب)
    *   **family_name** (اسم العائلة)
    *   **level** (مرحلة الطالب)

#### Roles

*   **admin**: يمتلك صلاحيات إدارية كاملة.
*   **teacher**: يمتلك صلاحيات إدارية محدودة.
*   **student**: يمتلك صلاحيات إدارية محدودة.

### Contact Developer Details

*   **اسم المطور**: [اسمك]
*   **بريد إلكتروني**: [بريدك الإلكتروني]
*   **رقم الهاتف**: [رقمك الهاتفي]
*   **لينك لبروفايل المطور**: [لينك لبروفايلك]

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
