<script>
    // ===== Slide foto =====
    function pcUpdate(pc) {
        const t = pc.querySelector('.pc-track');
        const n = parseInt(pc.dataset.count, 10) || 1;
        if (!t || n < 2) return;
        const i = Math.min(n - 1, Math.max(0, Math.round(t.scrollLeft / t.clientWidth)));
        const counter = pc.querySelector('.pc-counter');
        if (counter) counter.textContent = (i + 1) + '/' + n;
        pc.querySelectorAll('.pc-dot').forEach((d, k) => {
            d.classList.toggle('bg-white', k === i);
            d.classList.toggle('bg-white/50', k !== i);
        });
        pc.querySelector('.pc-prev')?.classList.toggle('invisible', i === 0);
        pc.querySelector('.pc-next')?.classList.toggle('invisible', i === n - 1);
    }

    document.addEventListener('scroll', function (e) {
        const t = e.target;
        if (t && t.classList && t.classList.contains('pc-track')) pcUpdate(t.closest('.pc'));
    }, true);

    // ===== Klik: panah slide + tombol like =====
    document.addEventListener('click', async function (e) {
        const nav = e.target.closest('.pc-prev, .pc-next');
      if (nav) {
            const track = nav.closest('.pc').querySelector('.pc-track');
            const n = parseInt(nav.closest('.pc').dataset.count, 10) || 1;
            const cur = Math.round(track.scrollLeft / track.clientWidth);
            const target = Math.min(n - 1, Math.max(0, cur + (nav.classList.contains('pc-next') ? 1 : -1)));
            track.scrollTo({ left: target * track.clientWidth, behavior: 'smooth' });
            return;
        }

        const btn = e.target.closest('.post-like-btn');
        if (!btn || btn.dataset.busy) return;
        btn.dataset.busy = '1';

        try {
            const res = await fetch(btn.dataset.url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': btn.dataset.token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (res.status === 401 || res.status === 419) {
                window.location.href = '{{ route('login') }}';
                return;
            }
            if (!res.ok) return;

            const data = await res.json();
            const icon = btn.querySelector('i');
            btn.querySelector('.like-count').textContent = data.count;
            icon.className = (data.liked ? 'fa-solid' : 'fa-regular') + ' fa-heart';
            btn.classList.toggle('text-sultan-ruby', data.liked);
            btn.classList.toggle('text-zinc-500', !data.liked);
        } catch (err) {
            // gagal jaringan: abaikan
        } finally {
            delete btn.dataset.busy;
        }
    });
</script>