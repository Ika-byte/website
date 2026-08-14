/* === reviews.js === */

document.addEventListener('DOMContentLoaded', () => {
    loadDynamicReviews();
});

function loadDynamicReviews() {
    
    const container = document.getElementById('review-grid');
    if (!container) return;

    container.innerHTML = '<p class="text-center col-span-3 text-gray-600">Memuat review terbaru...</p>';

    // Tentukan API endpoint
    const usersApiUrl = 'https://dummyjson.com/users?limit=3';
    const commentsApiUrl = 'https://dummyjson.com/comments?limit=3';

    // Kita akan panggil 2 API sekaligus
    Promise.all([
        fetch(usersApiUrl),
        fetch(commentsApiUrl)
    ])
    .then(responses => {
        // Pastikan kedua respons "ok"
        return Promise.all(responses.map(res => res.json()));
    })
    .then(data => {
        // data[0] berisi hasil dari usersApiUrl
        // data[1] berisi hasil dari commentsApiUrl
        
        const users = data[0].users;
        const comments = data[1].comments;

        // Bersihkan kontainer
        container.innerHTML = '';

        // Gabungkan dan tampilkan review
        for (let i = 0; i < users.length; i++) {
            const user = users[i];
            const comment = comments[i];

            const reviewCardHtml = 
                <div class="bg-white p-6 rounded-lg shadow-lg smooth-transform border-t-4 border-rose-500 flex flex-col">
                    <div class="flex items-center mb-4">
                        <div>
                            <p class="font-bold text-gray-800">${user.firstName} ${user.lastName}</p>
                            <p class="text-sm text-gray-500">${user.company.title}</p>
                        </div>
                    </div>
                    <div class="flex items-center mb-4">
               <span class="text-3xl text-yellow-500 mr-2">★★★★★</span>
                </div>
                    <p class="italic text-gray-700 mb-4 flex-grow">"${comment.body}"</p>
                    <div class="text-sm font-medium text-gray-500">— ${user.firstName} dari ${user.address.city}</div>
                </div>
            ;
            
            container.insertAdjacentHTML('beforeend', reviewCardHtml);
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        container.innerHTML = `<p class="text-center col-span-3 text-red-500">Gagal memuat review. ${error.message}</p>`;
    });
}