// Fonctions fetch() vers backend, configuration de l'API

const API_URL = 'http://localhost:8000/index.php';

//  FILMS 

async function getAllMovies() {
    try {
        const response = await fetch(`${API_URL}?action=movies`);
        if (!response.ok) throw new Error('Erreur lors de la récupération des films');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function getMovieById(id) {
    try {
        const response = await fetch(`${API_URL}?action=movies&id=${id}`);
        if (!response.ok) throw new Error('Film introuvable');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function createMovie(movieData) {
    try {
        const response = await fetch(`${API_URL}?action=movies`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(movieData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la création');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function updateMovie(id, movieData) {
    try {
        const response = await fetch(`${API_URL}?action=movies&id=${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(movieData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la modification');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function deleteMovie(id) {
    try {
        const response = await fetch(`${API_URL}?action=movies&id=${id}`, {
            method: 'DELETE'
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la suppression');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

//  SALLES

async function getAllRooms() {
    try {
        const response = await fetch(`${API_URL}?action=rooms`);
        if (!response.ok) throw new Error('Erreur lors de la récupération des salles');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function getAllRoomsIncludingInactive() {
    try {
        const response = await fetch(`${API_URL}?action=rooms&include_inactive=true`);
        if (!response.ok) throw new Error('Erreur lors de la récupération des salles');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function getRoomById(id) {
    try {
        const response = await fetch(`${API_URL}?action=rooms&id=${id}`);
        if (!response.ok) throw new Error('Salle introuvable');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function createRoom(roomData) {
    try {
        const response = await fetch(`${API_URL}?action=rooms`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(roomData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la création');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function updateRoom(id, roomData) {
    try {
        const response = await fetch(`${API_URL}?action=rooms&id=${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(roomData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la modification');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function deleteRoom(id) {
    try {
        const response = await fetch(`${API_URL}?action=rooms&id=${id}`, {
            method: 'DELETE'
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la désactivation');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function restoreRoom(id) {
    try {
        const response = await fetch(`${API_URL}?action=rooms&id=${id}&restore=true`, {
            method: 'POST'
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la réactivation');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

//  SÉANCES 

async function getAllScreenings() {
    try {
        const response = await fetch(`${API_URL}?action=screenings`);
        if (!response.ok) throw new Error('Erreur lors de la récupération des séances');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function getScreeningById(id) {
    try {
        const response = await fetch(`${API_URL}?action=screenings&id=${id}`);
        if (!response.ok) throw new Error('Séance introuvable');
        return await response.json();
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function createScreening(screeningData) {
    try {
        const response = await fetch(`${API_URL}?action=screenings`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(screeningData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la création');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function updateScreening(id, screeningData) {
    try {
        const response = await fetch(`${API_URL}?action=screenings&id=${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(screeningData)
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la modification');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

async function deleteScreening(id) {
    try {
        const response = await fetch(`${API_URL}?action=screenings&id=${id}`, {
            method: 'DELETE'
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.error || 'Erreur lors de la suppression');
        }
        
        return data;
    } catch (error) {
        console.error('Erreur:', error);
        throw error;
    }
}

//  UTILITAIRES 

function showMessage(message, type = 'info') {
    const container = document.getElementById('message-container');
    if (!container) return;
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message message-${type}`;
    messageDiv.textContent = message;
    
    container.innerHTML = '';
    container.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatDateForInput(dateString) {
    const date = new Date(dateString);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    return `${year}-${month}-${day}T${hours}:${minutes}`;
}

function convertToMySQLDateTime(datetimeLocal) {
    const date = new Date(datetimeLocal);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = '00';
    
    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}