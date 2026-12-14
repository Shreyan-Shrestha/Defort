import 'bootstrap'
import './bootstrap';

const track = document.querySelector('.services-track');

if (track) {
    const move = (direction) => {
        const card = track.querySelector('.services-slide');
        const maxScroll = track.scrollWidth - track.clientWidth;

        if (direction > 0 && track.scrollLeft >= maxScroll - 5) {
            track.scrollTo({ left: 0 });
        } else if (direction < 0 && track.scrollLeft <= 5) {
            track.scrollTo({ left: maxScroll });
        } else {
            track.scrollBy({ left: direction * card.offsetWidth });
        }
    };

    document.querySelector('.services-prev').addEventListener('click', () => move(-1));
    document.querySelector('.services-next').addEventListener('click', () => move(1));
}
