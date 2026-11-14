<div id="selected-user-info" class="col-12" hidden>
    <div class="card border mb-0">
        <div class="card-body d-flex align-items-center gap-3">
            <img id="selected-user-photo" src="" alt="User profile picture" class="rounded-circle border" width="88" height="88" style="object-fit:cover;display:none">
            <div id="selected-user-photo-placeholder" class="rounded-circle border bg-light text-muted d-flex align-items-center justify-content-center" style="width:88px;height:88px">No photo</div>
            <div class="row flex-grow-1 g-2">
                <div class="col-sm-4"><span class="text-muted">User ID</span><div id="selected-user-id" class="fw-semibold"></div></div>
                <div class="col-sm-4"><span class="text-muted">Last Name</span><div id="selected-user-lastname" class="fw-semibold"></div></div>
                <div class="col-sm-4"><span class="text-muted">Father's Name</span><div id="selected-user-father" class="fw-semibold"></div></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const panel = document.getElementById('selected-user-info');
        const photo = document.getElementById('selected-user-photo');
        const placeholder = document.getElementById('selected-user-photo-placeholder');
        const display = (select) => {
            const option = select.options[select.selectedIndex];
            if (!option || !option.value) {
                panel.hidden = true;
                return;
            }

            panel.hidden = false;
            document.getElementById('selected-user-id').textContent = option.value;
            document.getElementById('selected-user-lastname').textContent = option.dataset.lastname || '—';
            document.getElementById('selected-user-father').textContent = option.dataset.fatherName || '—';
            if (option.dataset.photo) {
                photo.src = option.dataset.photo;
                photo.style.display = '';
                placeholder.style.display = 'none';
            } else {
                photo.removeAttribute('src');
                photo.style.display = 'none';
                placeholder.style.display = '';
            }
        };

        document.querySelectorAll('select[name="user_id"]').forEach((select) => {
            select.addEventListener('change', () => display(select));
            if (select.value) display(select);
        });
    });
</script>
