@vite(['resources/css/sitebar.css'])

<aside class="sidebar">
    <div class="sidebar-section">
        <h3 class="sidebar-title collapsible">Users</h3>
        <ul class="sidebar-list collapsible-content">
            <li><a href="{{ route('listadmin') }}">ListAdminUser</a></li>
            <li><a href="{{ route('listuser') }}">ListUser</a></li>
            <li><a href="{{ route('listbanuser') }}">ListBanUser</a></li>
        </ul>
    </div>

    <div class="sidebar-section">
        <h3 class="sidebar-title collapsible">Category</h3>
        <ul class="sidebar-list collapsible-content">
            <li><a href="#">ไม้ประดับ</a></li>
            <li><a href="#">ไม้แต่งสวน</a></li>
            <li><a href="#">ไม้พืชผล</a></li>
        </ul>
    </div>

    <div class="sidebar-section">
        <h3 class="sidebar-title collapsible">Setting</h3>
        <ul class="sidebar-list collapsible-content">
            <li><a href="#">Profile setting</a></li>
        </ul>
    </div>
</aside>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const collapsibles = document.querySelectorAll('.sidebar-title.collapsible');

    collapsibles.forEach(title => {
        title.addEventListener('click', () => {
            const content = title.nextElementSibling;
            if (content) {
                const isExpanded = content.style.maxHeight && content.style.maxHeight !== '0px';
                
                if (isExpanded) {
                    content.style.maxHeight = '0';
                } else {
                    content.style.maxHeight = content.scrollHeight + 'px';
                }

                title.classList.toggle('active', !isExpanded);
            }
        });
    });
});
</script>


