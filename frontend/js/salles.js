//Logique page salles

document.addEventListener('DOMContentLoaded', loadRooms);

async function loadRooms() {
    const container = document.getElementById('rooms-list');
    const showInactive = document.getElementById('show-inactive').checked;
    
    try {
        container.innerHTML = '<div class="loading">Chargement des salles</div>';
        
        const rooms = showInactive ? await getAllRoomsIncludingInactive() : await getAllRooms();
        
        if (rooms.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <p>Aucune salle enregistrée</p>
                    <button class="btn" onclick="openCreateModal()">Ajouter la première salle</button>
                </div>
            `;
            return;
        }
        
        container.innerHTML = '';
        
        rooms.forEach(room => {
            const card = createRoomCard(room);
            container.appendChild(card);
        });
        
    } catch (error) {
        container.innerHTML = `
            <div class="message message-error">
                Erreur lors du chargement des salles : ${error.message}
            </div>
        `;
    }
}

function createRoomCard(room) {
    const card = document.createElement('div');
    card.className = 'item-card';
    
    if (!room.active) {
        card.style.opacity = '0.6';
        card.style.border = '2px solid #e74c3c';
    }
    
    const statusBadge = room.active 
        ? '<span style="color: #27ae60; font-weight: bold;">✓ Active</span>' 
        : '<span style="color: #e74c3c; font-weight: bold;">✗ Désactivée</span>';
    
    card.innerHTML = `
        <h3>${room.name} ${statusBadge}</h3>
        <div class="item-details">
            <p><strong>Capacité :</strong> ${room.capacity} places</p>
            ${room.type ? `<p><strong>Type :</strong> ${room.type}</p>` : ''}
        </div>
        <div class="item-actions">
            <button class="btn" onclick="editRoom(${room.id})">Modifier</button>
            ${room.active 
                ? `<button class="btn btn-danger" onclick="confirmDeleteRoom(${room.id}, '${room.name.replace(/'/g, "\\'")}')">Désactiver</button>`
                : `<button class="btn btn-success" onclick="confirmRestoreRoom(${room.id}, '${room.name.replace(/'/g, "\\'")}')">Réactiver</button>`
            }
        </div>
    `;
    
    return card;
}

function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Ajouter une salle';
    document.getElementById('room-form').reset();
    document.getElementById('room-id').value = '';
    document.getElementById('room-modal').classList.add('active');
}

async function editRoom(id) {
    try {
        const room = await getRoomById(id);
        
        document.getElementById('modal-title').textContent = 'Modifier la salle';
        document.getElementById('room-id').value = room.id;
        document.getElementById('name').value = room.name;
        document.getElementById('capacity').value = room.capacity;
        document.getElementById('type').value = room.type || '';
        
        document.getElementById('room-modal').classList.add('active');
        
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

function closeModal() {
    document.getElementById('room-modal').classList.remove('active');
}

document.getElementById('room-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const roomData = {
        name: document.getElementById('name').value.trim(),
        capacity: parseInt(document.getElementById('capacity').value),
        type: document.getElementById('type').value.trim() || null
    };
    
    const roomId = document.getElementById('room-id').value;
    
    try {
        if (roomId) {
            await updateRoom(roomId, roomData);
            showMessage('Salle modifiée avec succès', 'success');
        } else {
            await createRoom(roomData);
            showMessage('Salle créée avec succès', 'success');
        }
        
        closeModal();
        loadRooms();
        
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
});

async function confirmDeleteRoom(id, name) {
    if (!confirm(`Êtes-vous sûr de vouloir désactiver la salle "${name}" ?\n\nLa salle sera désactivée (soft delete) mais les séances passées resteront visibles.\n\nSi des séances futures existent, la désactivation sera impossible.`)) {
        return;
    }
    
    try {
        await deleteRoom(id);
        showMessage('Salle désactivée avec succès', 'success');
        loadRooms();
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

async function confirmRestoreRoom(id, name) {
    if (!confirm(`Voulez-vous réactiver la salle "${name}" ?`)) {
        return;
    }
    
    try {
        await restoreRoom(id);
        showMessage('Salle réactivée avec succès', 'success');
        loadRooms();
    } catch (error) {
        showMessage('Erreur : ' + error.message, 'error');
    }
}

document.getElementById('room-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});