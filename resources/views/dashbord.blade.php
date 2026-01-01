<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة متابعة الطلاب</title>
    <link rel="stylesheet" href="{{ asset('/css/dashbord.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div class="header">
    <a href="{{ route('profile.show') }}" class="info-card-link">
        <div class="info-card">
            <div class="teacher-info">
                الأستاذ : {{ auth()->user()->name }}<br>
                الجامع : {{ auth()->user()->mosque }}<br>
                الحلقة : {{ auth()->user()->classroom }}
            </div>

            <div class="students-count">
                <p>عدد الطلاب</p>
                <div class="count" id="studentsCount">
                    {{ $students->count() }}
                </div>
            </div>
        </div>
    </a>
</div>



<div class="content">
    <div id="students-container">

        @foreach($students as $student)
        <div class="student-row" data-id="{{ $student->student_id }}">
            <input class="name" value="{{ $student->student_name }}">
            <input class="surah" value="{{ $student->data->the_surah ?? '' }}">
            <input class="ayah" value="{{ $student->data->the_ayah ?? '' }}">
            <button class="save">حفظ</button>
            <button class="edit">تعديل</button>
            <button class="delete">حذف</button>
        </div>
        <div class="divider"></div>
        @endforeach

        <div class="student-row">
            <button id="addStudent" class="add-btn">إضافة طالب</button>
        </div>

    </div>
</div>

<!-- Notification Bar -->
<div id="notification"></div>

<!-- Confirm Bar -->
<div id="confirmBar">
    <span id="confirmMessage"></span>
    <button id="confirmYesBtn">نعم</button>
    <button id="confirmNoBtn">لا</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
const container = document.getElementById('students-container');
const notification = document.getElementById('notification');
const confirmBar = document.getElementById('confirmBar');
const confirmMessage = document.getElementById('confirmMessage');
const confirmYesBtn = document.getElementById('confirmYesBtn');
const confirmNoBtn = document.getElementById('confirmNoBtn');

let confirmCallback = null;

// ==================== الإشعارات ====================
function showNotification(msg, color = '#e53935'){
    notification.textContent = msg;
    notification.style.backgroundColor = color;
    notification.classList.add('show');
    setTimeout(() => notification.classList.remove('show'), 3000);
}

// ==================== التأكيد ====================
function showConfirm(msg, cb, row = null){
    confirmMessage.textContent = msg;
    confirmBar.style.display = 'flex';
    confirmCallback = cb;
    if(row){
        confirmCallback.row = row;

        // 🔧 نحفظ القيم الأصلية من dataset قبل الحفظ
        confirmCallback.tempValues = {
            name: row.dataset.originalName,
            surah: row.dataset.originalSurah,
            ayah: row.dataset.originalAyah
        };
    }
}


function hideConfirm(){
    confirmBar.style.display = 'none';
    confirmCallback = null;
}

// الضغط على "لا" يرجع الصف للقيم قبل الضغط على حفظ
confirmNoBtn.onclick = () => {
    if(confirmCallback?.row){
        const row = confirmCallback.row;
        if(row.dataset.id){
            // نرجع القيم الأصلية كما هي قبل التعديل
            const temp = confirmCallback.tempValues;
            row.querySelector('.name').value  = temp.name;
            row.querySelector('.surah').value = temp.surah;
            row.querySelector('.ayah').value  = temp.ayah;

            setSavedState(row);
        } else {
            row.remove();
        }
    }
    hideConfirm();
};


// ==================== الصفوف الحالية ====================
document.querySelectorAll('.student-row').forEach(row => {
    if(row.dataset.id){
        setSavedState(row);
        row.dataset.originalName = row.querySelector('.name').value;
        row.dataset.originalSurah = row.querySelector('.surah').value;
        row.dataset.originalAyah = row.querySelector('.ayah').value;
    }
    bindRow(row);
});

// ==================== إضافة طالب ====================
document.getElementById('addStudent')?.addEventListener('click', () => {
    const emptyRow = Array.from(container.querySelectorAll('.student-row'))
        .some(row => !row.dataset.id && row.querySelector('.name'));

    if(emptyRow){
        showNotification('أكمل بيانات الطالب الحالي قبل إضافة آخر.');
        return;
    }

    const row = document.createElement('div');
    row.className = 'student-row';
    row.innerHTML = `
        <input class="name" placeholder="اسم الطالب">
        <input class="surah" placeholder="السورة">
        <input class="ayah" placeholder="الآية">
        <button class="save">حفظ</button>
        <button class="edit" disabled>تعديل</button>
        <button class="delete">حذف</button>
    `;

    container.insertBefore(row, container.lastElementChild);
    bindRow(row);
});

// ==================== ربط الصف ====================
function bindRow(row){
    row.querySelector('.save')?.addEventListener('click', () =>
        showConfirm('هل أنت متأكد من الحفظ؟', () => saveStudent(row), row)
    );

    row.querySelector('.edit')?.addEventListener('click', () =>
        setEditState(row)
    );

    row.querySelector('.delete')?.addEventListener('click', () =>
        showConfirm('هل تريد حذف الطالب؟', () => deleteStudent(row))
    );
}

// ==================== زر "نعم" ====================
confirmYesBtn.onclick = () => {
    if(confirmCallback) confirmCallback();
    hideConfirm();
};

// ==================== حفظ البيانات ====================
function saveStudent(row){
    const nameInput  = row.querySelector('.name');
    const surahInput = row.querySelector('.surah');
    const ayahInput  = row.querySelector('.ayah');

    const name  = nameInput.value;
    const surah = surahInput.value;
    const ayah  = ayahInput.value;

    if(
        row.dataset.originalName === name &&
        row.dataset.originalSurah === surah &&
        row.dataset.originalAyah === ayah
    ){
        setSavedState(row);
        showNotification('لم يتم تغيير أي بيانات.', '#bfad38');
        return;
    }

    const data = { student_name: name, the_surah: surah, the_ayah: ayah };
    const id = row.dataset.id;
    const url = id ? `/dashbord/${id}` : `/dashbord/create`;
    const method = id ? 'PATCH' : 'POST';

    fetch(url, {
        method,
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if(res.error){
            showNotification(res.error);
            return;
        }

        if(!row.dataset.id){
            row.dataset.id = res.id;
        }

        // تثبيت القيم الجديدة فعليًا في الواجهة
        nameInput.value  = name;
        surahInput.value = surah;
        ayahInput.value  = ayah;

        row.dataset.originalName  = name;
        row.dataset.originalSurah = surah;
        row.dataset.originalAyah  = ayah;

        setSavedState(row);
        showNotification('تم حفظ البيانات بنجاح.', '#606C38');
    });
}

// ==================== الحالات ====================
function setSavedState(row){
    row.querySelectorAll('input').forEach(i => {
        i.disabled = true;
        i.style.backgroundColor = '#C3CEA1';
    });
    row.querySelector('.save').disabled = true;
    row.querySelector('.edit').disabled = false;
    row.classList.remove('editing');
    row.classList.add('saved');
}

function setEditState(row){
    row.querySelectorAll('input').forEach(i => {
        i.disabled = false;
        i.style.backgroundColor = '#f4f1de';
    });
    row.querySelector('.save').disabled = false;
    row.querySelector('.edit').disabled = true;
    row.classList.add('editing');
    row.classList.remove('saved');
}

// ==================== إلغاء التعديل عند الضغط خارج الصف ====================
document.addEventListener('click', (e) => {
    document.querySelectorAll('.student-row.editing').forEach(row => {
        if (!row.contains(e.target)) {
            row.querySelector('.name').value  = row.dataset.originalName ?? '';
            row.querySelector('.surah').value = row.dataset.originalSurah ?? '';
            row.querySelector('.ayah').value  = row.dataset.originalAyah ?? '';
            setSavedState(row);
        }
    });
});

// ==================== حذف ====================
function deleteStudent(row){
    const id = row.dataset.id;
    if(!id){
        row.remove();
        showNotification('تم حذف الطالب.', '#e53935');
        return;
    }

    fetch(`/dashbord/${id}`, {
        method:'DELETE',
        headers:{'X-CSRF-TOKEN':csrf}
    }).then(() => {
        row.remove();
        showNotification('تم حذف الطالب.', '#e53935');
    });
}

});
</script>



</body>
</html>
