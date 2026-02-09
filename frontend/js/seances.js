//Logique page salles

document.addEventListener('DOMContentLoaded', loadScreenings);

async function loadScreenings() {
    const container = document.getElementById('screenings-list');
    
    try {
        container.innerHTML = '<div class="loading">Chargement des séances</div>';
        
        const screenings = await getAllScreenings();
        
        if (screenings.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <p>Aucune séance programmée</p>
                    <button class="btn" onclick="openCreateModal()">Ajouter la première séance</button>
                </div>
            `;
            return;
        }
        
        container.innerHTML = '';
        
        screenings.sort((a, b) => new Date(b.start_time) - new Date(a.start_time));
        
        screenings.forEach(screening => {
            const card = createScreeningCard(screening);
            container.appendChild(card);
        });
        
    } catch (error) {
        container.innerHTML = `
            <div class="message message-error">
                Erreur lors du chargement des séances : ${error.message}
            </div>
        `;
    }
}

function createScreeningCard(screening) {
    const card = document.createElement('div');
    card.className = 'item-card';
    
    const startDate = new Date(screening.start_time);
    const endDate = new Date(startDate.getTime() + screening.movie_duration * 60000);
    
    const isPast = startDate < new Date();
    if (isPast) {
        card.style.opacity = '0.7';
    }
    
    const statusBadge = isPast 
        ? '<span style="color: #95a5a6;">Passée</span>' 
        : '<span style="color: #27ae60;">À venir</span>';
    
    card.innerHTML = `
        <h3>🎬 ${screening.movie_title} ${statusBadge}</h3>
        <div class="item-details">
            <p><strong>Salle :</strong> ${screening.room_name}${screening.room_type ? ` (${screening.room_type})` : ''}</p>
            <p><strong>Date :</strong> ${formatDate(screening.start_time)}</p>
            <p><strong>Durée :</strong> ${screening.movie_duration} minutes</p>
            <p><strong>Fin prévue :</strong> ${endDate.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</p>
        </div>
        <div class="item-actions">
            <button class="btn" onclick="editScreening(${screening.id})">Modifier</button>
            <button class="btn btn-danger" onclick="confirmDeleteScreening(${screening.id}, '${screening.movie_title.replace(/'/g, "\\'")}')">Supprimer</button>
        </div>
    `;
    
    return card;
}

async function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Ajouter une séance';
    document.getElementById('screening-form').reset();
    document.getElementById('screening-id').value = '';
    
    await loadMoviesAndRooms();
    
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('start_time').value = now.toISOString().slice(0, 16);
    
    document.getElementById('screening-modal').classList.add('active');
}

async function loadMoviesAndRooms() {
    try {
        const movies = await getAllMovies();
        const movieSelect = document.getElementById('movie_id');
        movieSelect.innerHTML = '<option value="">Choisir un film</option>';
        
        movies.forEach(movie => {
            const option = document.createElement('option');
            option.value = movie.id;
            option.textContent = `${movie.title} (${movie.duration} min)`;
            movieSelect.appendChild(option);
        });
        
        const rooms = await getAllRooms();
        const roomSelect = document.getElementById('room_id');
        roomSelect.innerHTML = '<option value="">Choisir une salle</option>';
        
        rooms.forEach(room => {
            const option = document.createElement('option');
            option.value = room.id;
            option.textContent = `${room.name}${room.type ? ` (${room.type})` : ''} - ${room.capacity} places`;
            roomSelect.appendChild(option);
        });
        
    } catch (error) {
        showMessage('Erreur lors du chargement des films et salles : ' + error.message, 'error');
    }
}

async function editScreening(id) {
    try {
        const screening = await getScreeningById(id);
        
        await loadMoviesAndRooms();
        
        document.getElementById('modal-title').textContent = 'Modifier la séance';
        document.getElementById('screening-id').value = screening.id;
        document.getElementById('movie_id').value = screening.movie_id;
        document.getElementById('room_id').value = screening.room_id;
        
        document.getElementById('start_time').value = formatDateForInput(screening.start_time);
        
        document.getElementById('screening-modal').classList.add('active');
        
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

function closeModal() {
    document.getElementById('screening-modal').classList.remove('active');
}

document.getElementById('screening-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const screeningData = {
        movie_id: parseInt(document.getElementById('movie_id').value),
        room_id: parseInt(document.getElementById('room_id').value),
        start_time: convertToMySQLDateTime(document.getElementById('start_time').value)
    };
    
    const screeningId = document.getElementById('screening-id').value;
    
    try {
        if (screeningId) {
            await updateScreening(screeningId, screeningData);
            showMessage('Séance modifiée avec succès', 'success');
        } else {
            await createScreening(screeningData);
            showMessage('Séance créée avec succès', 'success');
        }
        
        closeModal();
        loadScreenings();
        
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
});

async function confirmDeleteScreening(id, movieTitle) {
    if (!confirm(`Êtes-vous sûr de vouloir supprimer la séance du film "${movieTitle}" ?`)) {
        return;
    }
    
    try {
        await deleteScreening(id);
        showMessage('Séance supprimée avec succès', 'success');
        loadScreenings();
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

document.getElementById('screening-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});