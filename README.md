<div dir="rtl">

# Synonym Dictionary: CI/CD Project

مشروع مساق **UNIX Environment and Tools** (جامعة النجاح الوطنية، د. أحمد عوّاد).

تطبيق ويب صغير: المستخدم بكتب كلمة، وبيطلعله مرادفها. الهدف الأساسي هو أتمتة الرفع والبناء والنشر (CI/CD).

> ملاحظة: خطوات المشروع وملفاته، ومنها هاد الـ README، انعملت بمساعدة Claude (أداة AI).

## 1. الفكرة العامة


</div>

```mermaid
flowchart LR
    A[VSCode على Windows] -->|SSH| B[Ubuntu على WSL 2]
    B -->|push.sh| C[GitHub]
    C -->|pollSCM كل دقيقة| D[Jenkins]
    D -->|docker compose| E[web: PHP + Apache]
    E --> F[(db: MySQL)]
    G[المتصفح] -->|port 8085| E
```

<div dir="rtl">

## 2. المصطلحات

| المصطلح | معناه |
|---|---|
| Server | a machine that provides services to clients |
| SSH | a protocol for secure remote access |
| Image | a read-only template used to create containers |
| Container | a running, isolated instance of an image |
| Docker Compose | a tool that runs multiple containers from one YAML file |
| CI/CD | automatically building, testing and deploying code changes |

## 3. ملفات المشروع

| الملف | شو بعمل |
|---|---|
| `app/index.html` | صفحة فيها form بتبعت الكلمة على `search.php` |
| `app/search.php` | بتصل بالـ database وبعرض المرادف (prepared statement ضد SQL Injection) |
| `database/init.sql` | بعمل جدول `words` وبعبّيه |
| `database/Dockerfile` | MySQL 8.4 وبنسخ جواه `init.sql` |
| `Dockerfile` | PHP 8.4 مع Apache و extension `mysqli` |
| `docker-compose.yml` | بشغّل `web` و `db`، والـ web بستنى لحد ما الـ db تصير healthy |
| `Jenkinsfile` | المراحل: Build, Test, Deploy, Check |
| `push.sh` | add و commit و pull و push بأمر واحد |

## 4. شو عملنا بالترتيب (من الصفر)

### 4.1 فحص الجهاز

</div>

```bash
lsb_release -ds
git --version
docker --version
docker compose version
java -version
systemctl is-active ssh docker jenkins
```

<div dir="rtl">

### 4.2 الـ packages

</div>

```bash
sudo apt update
sudo apt install -y git curl openssh-server docker.io docker-compose-v2
sudo systemctl enable --now ssh docker
sudo usermod -aG docker $USER
```

<div dir="rtl">

### 4.3 SSH من VSCode
- extension: **Remote - SSH**
- `Ctrl + Shift + P` ثم **Remote-SSH: Connect to Host** ثم `ssh tala_shilleh@localhost`
- فولدر المشروع:


</div>

```bash
mkdir -p ~/synonym-app/app ~/synonym-app/database
```

<div dir="rtl">

![فولدرات المشروع عبر SSH](docs/images/ssh-folders.png)

### 4.4 تشغيل التطبيق

</div>

```bash
cd ~/synonym-app
docker compose up -d --build
docker compose ps
```

<div dir="rtl">
وبعدها `http://localhost:8085`

![البحث عن happy](docs/images/search-happy.png)

### 4.5 GitHub (أول رفعة)

</div>

```bash
git config --global user.name "Tala"
git config --global user.email "YOUR_EMAIL"
git init -b main
git remote add origin https://github.com/talashilleh/synonym-app.git
git add .
git commit -m "Organize synonym app project"
git push -u origin main
```

<div dir="rtl">
الباسورد هو **Personal Access Token**، وما بينحط بأي ملف.

### 4.6 Jenkins

</div>

```bash
sudo apt install -y fontconfig openjdk-21-jre wget
sudo mkdir -p /etc/apt/keyrings
sudo wget -O /etc/apt/keyrings/jenkins-keyring.asc https://pkg.jenkins.io/debian-stable/jenkins.io-2026.key
echo "deb [signed-by=/etc/apt/keyrings/jenkins-keyring.asc] https://pkg.jenkins.io/debian-stable binary/" | sudo tee /etc/apt/sources.list.d/jenkins.list
sudo apt update
sudo apt install -y jenkins
sudo usermod -aG docker jenkins
sudo systemctl restart jenkins
sudo cat /var/lib/jenkins/secrets/initialAdminPassword
```

<div dir="rtl">
بعدها على `http://localhost:8080`:
1. **Install suggested plugins** وعمل حساب admin.
2. **New Item** باسم `synonym-app` ونوعه **Pipeline**.
3. **Pipeline script from SCM**، ثم Git، ورابط الـ repo، والـ branch `*/main`، والـ Script Path `Jenkinsfile`.
4. **Build Now** أول مرة.

![أول build ناجح](docs/images/jenkins-build.png)

### 4.7 تجربة النشر التلقائي

</div>

```bash
sed -i "s/('easy', 'simple');/('easy', 'simple'),\n('cold', 'chilly');/" database/init.sql
./push.sh
```

<div dir="rtl">
بعد الرفع طلعت الكلمة الجديدة بالموقع بدون تشغيل Docker يدوي:

![البحث عن cold](docs/images/search-cold.png)

## 5. مشاكل صارت وكيف انحلت

| المشكلة | الحل |
|---|---|
| `docker could not be found in this WSL 2 distro` | تثبيت `docker.io` و `docker-compose-v2` جوّا Ubuntu |
| `Permission denied (publickey,password)` بـ VSCode | تغيير الباسورد: `wsl -u root passwd tala_shilleh` |
| `docker-credential-desktop.exe not found` | `mv ~/.docker/config.json ~/.docker/config.json.bak` |

## 6. التشغيل بعدين

1. افتحي Ubuntu وخليه مفتوح.
2. `cd ~/synonym-app && docker compose up -d`
3. الموقع: `http://localhost:8085`، و Jenkins: `http://localhost:8080`

وعلى جهاز جديد، بعد تثبيت Docker:

</div>

```bash
git clone https://github.com/talashilleh/synonym-app.git
cd synonym-app
docker compose up -d --build
```

<div dir="rtl">

انتبهي: إذا عدّلتي `init.sql` وشغّلتي يدوي، لازم `docker compose down -v` أول (بتمسح الداتا وبتعبّيها من جديد). وباسورد الـ database (`root`) للتجربة المحلية بس.

## 7. مقارنة مع مطاليب المشروع

| # | المطلوب | الوضع |
|---|---|---|
| 1 | Application server | ✅ Ubuntu 26.04 على WSL 2 |
| 2 | Packages (frontend, backend, database) | ✅ HTML, PHP, MySQL داخل containers |
| 3 | SSH من client بـ VSCode | ✅ الـ client هو Windows على نفس الجهاز |
| 4 | Database + GUI + synonym | ✅ (ورقة المشروع بتسميه restaurant recommendation بس الوصف قاموس مرادفات) |
| 5 | GitHub + bash script، وكل عضو يرفع شغله | ⚠️ السكربت موجود، بس الرفع من حساب واحد |
| 6 | Jenkins: pull, build, run, deploy | ✅ PHP ما بتتعمل compile، فالـ Test هو syntax check |
| 7 | Accessible by clients | ⚠️ تجرّب على localhost بس، مش من جهاز تاني |
| 8 | Feedback ونشر تلقائي | ⚠️ النشر بعد التعديل اشتغل، بس ما في feedback موثّق من client |

</div>
