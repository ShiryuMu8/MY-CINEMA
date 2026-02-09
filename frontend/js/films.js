//Logique page films

let currentPage = 1;
const itemsPerPage = 10;

document.addEventListener('DOMContentLoaded', () => loadMovies(1));

async function loadMovies(page = 1) {
    const container = document.getElementById('movies-list');
    const paginationContainer = document.getElementById('pagination');
    
    try {
        container.innerHTML = '<div class="loading">Chargement des films</div>';
        paginationContainer.innerHTML = '';
        
        const response = await fetch(`${API_URL}?action=movies&paginated=true&page=${page}&limit=${itemsPerPage}`);
        
        if (!response.ok) {
            throw new Error('Erreur lors de la récupération des films');
        }
        
        const result = await response.json();
        const movies = result.data;
        const pagination = result.pagination;
        
        currentPage = page;
        
        if (movies.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <p>Aucun film enregistré</p>
                    <button class="btn" onclick="openCreateModal()">Ajouter le premier film</button>
                </div>
            `;
            return;
        }
        
        container.innerHTML = '';
        
        movies.forEach(movie => {
            const card = createMovieCard(movie);
            container.appendChild(card);
        });
        
        createPagination(pagination);
        
    } catch (error) {
        container.innerHTML = `
            <div class="message message-error">
                Erreur lors du chargement des films : ${error.message}
            </div>
        `;
    }
}

function createPagination(pagination) {
    const container = document.getElementById('pagination');
    
    if (pagination.total_pages <= 1) {
        return;
    }
    
    container.innerHTML = '';
    
    if (pagination.current_page > 1) {
        const prevBtn = document.createElement('button');
        prevBtn.className = 'btn-pagination';
        prevBtn.textContent = '← Précédent';
        prevBtn.onclick = () => loadMovies(pagination.current_page - 1);
        container.appendChild(prevBtn);
    }
    
    const info = document.createElement('span');
    info.className = 'pagination-info';
    info.textContent = `Page ${pagination.current_page} / ${pagination.total_pages}`;
    container.appendChild(info);
    
    const pageNumbers = document.createElement('div');
    pageNumbers.className = 'pagination-numbers';
    
    for (let i = 1; i <= pagination.total_pages; i++) {
        if (
            i === 1 || 
            i === pagination.total_pages || 
            (i >= pagination.current_page - 1 && i <= pagination.current_page + 1)
        ) {
            const pageBtn = document.createElement('button');
            pageBtn.className = i === pagination.current_page ? 'btn-pagination active' : 'btn-pagination';
            pageBtn.textContent = i;
            pageBtn.onclick = () => loadMovies(i);
            pageNumbers.appendChild(pageBtn);
        } else if (
            i === pagination.current_page - 2 || 
            i === pagination.current_page + 2
        ) {
            const dots = document.createElement('span');
            dots.textContent = '...';
            dots.className = 'pagination-dots';
            pageNumbers.appendChild(dots);
        }
    }
    
    container.appendChild(pageNumbers);
    
    if (pagination.current_page < pagination.total_pages) {
        const nextBtn = document.createElement('button');
        nextBtn.className = 'btn-pagination';
        nextBtn.textContent = 'Suivant →';
        nextBtn.onclick = () => loadMovies(pagination.current_page + 1);
        container.appendChild(nextBtn);
    }
}

function createMovieCard(movie) {
    const card = document.createElement('div');
    card.className = 'item-card';
    
    card.innerHTML = `
        <h3>${movie.title}</h3>
        <div class="item-details">
            <p><strong>Durée :</strong> ${movie.duration} minutes</p>
            <p><strong>Année :</strong> ${movie.release_year}</p>
            ${movie.genre ? `<p><strong>Genre :</strong> ${movie.genre}</p>` : ''}
            ${movie.director ? `<p><strong>Réalisateur :</strong> ${movie.director}</p>` : ''}
            ${movie.description ? `<p><strong>Description :</strong> ${movie.description}</p>` : ''}
        </div>
        <div class="item-actions">
            <button class="btn" onclick="editMovie(${movie.id})">Modifier</button>
            <button class="btn btn-danger" onclick="confirmDeleteMovie(${movie.id}, '${movie.title.replace(/'/g, "\\'")}')">Supprimer</button>
        </div>
    `;
    
    return card;
}

function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Ajouter un film';
    document.getElementById('movie-form').reset();
    document.getElementById('movie-id').value = '';
    document.getElementById('movie-modal').classList.add('active');
}

async function editMovie(id) {
    try {
        const movie = await getMovieById(id);
        
        document.getElementById('modal-title').textContent = 'Modifier le film';
        document.getElementById('movie-id').value = movie.id;
        document.getElementById('title').value = movie.title;
        document.getElementById('description').value = movie.description || '';
        document.getElementById('duration').value = movie.duration;
        document.getElementById('release_year').value = movie.release_year;
        document.getElementById('genre').value = movie.genre || '';
        document.getElementById('director').value = movie.director || '';
        
        document.getElementById('movie-modal').classList.add('active');
        
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

function closeModal() {
    document.getElementById('movie-modal').classList.remove('active');
}

document.getElementById('movie-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const movieData = {
        title: document.getElementById('title').value.trim(),
        description: document.getElementById('description').value.trim() || null,
        duration: parseInt(document.getElementById('duration').value),
        release_year: parseInt(document.getElementById('release_year').value),
        genre: document.getElementById('genre').value.trim() || null,
        director: document.getElementById('director').value.trim() || null
    };
    
    const movieId = document.getElementById('movie-id').value;
    
    try {
        if (movieId) {
            await updateMovie(movieId, movieData);
            showMessage('Film modifié avec succès', 'success');
        } else {
            await createMovie(movieData);
            showMessage('Film créé avec succès', 'success');
        }
        
        closeModal();
        loadMovies(currentPage); 
        
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
});

async function confirmDeleteMovie(id, title) {
    if (!confirm(`Êtes-vous sûr de vouloir supprimer le film "${title}" ?\n\nAttention : La suppression n'est possible que si aucune séance n'est associée à ce film.`)) {
        return;
    }
    
    try {
        await deleteMovie(id);
        showMessage('Film supprimé avec succès', 'success');
        loadMovies(currentPage);
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

document.getElementById('movie-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});