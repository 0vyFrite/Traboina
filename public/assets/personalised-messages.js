(() => {
	const getBaseUrl = () => {
		const baseUrl = document.body?.getAttribute('data-base-url');
		if (baseUrl === null || baseUrl === undefined) {
			return '';
		}
		return baseUrl.replace(/\/$/, '');
	};

	// Load conversations from the API and update Alpine.js component
	const loadConversations = async () => {
		const baseUrl = getBaseUrl();
		try {
			const response = await fetch(`${baseUrl}/api/messages/conversation`, {
				method: 'GET',
				headers: {
					'Accept': 'application/json'
				},
				credentials: 'same-origin'
			});

			const data = await response.json();

			if (!response.ok || data.status !== 'success') {
				console.error('Failed to load conversations:', data.message);
				return [];
			}

			return data.data || [];
		} catch (error) {
			console.error('loadConversations error:', error);
			return [];
		}
	};

	const renderUserList = (users) => {
		const list = document.getElementById('user-list');
		if (!list) {
			return;
		}

		list.innerHTML = '';

		if (!users || users.length === 0) {
			const emptyItem = document.createElement('li');
			emptyItem.className = 'list-group-item text-muted';
			emptyItem.textContent = 'No users available.';
			list.appendChild(emptyItem);
			return;
		}

		users.forEach((user) => {
			const item = document.createElement('li');
			item.className = 'list-group-item';
			item.innerHTML = `
				<div class="form-check d-flex align-items-center">
					<input class="form-check-input user-checkbox" type="checkbox" data-user-id="${user.idUser}" id="user-${user.idUser}">
					<label class="form-check-label flex-grow-1 ms-2" for="user-${user.idUser}">
						<div class="fw-semibold">${user.nom || 'User'}</div>
						<div class="text-muted small">${user.email || ''}</div>
					</label>
				</div>
			`;
			list.appendChild(item);
		});
	};

	const closeModal = () => {
		const modalEl = document.getElementById('userListModal');
		if (!modalEl) {
			return;
		}

		if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
			const modal = window.bootstrap.Modal.getInstance(modalEl);
			if (modal) {
				modal.hide();
			}
			return;
		}

		modalEl.classList.remove('show');
		modalEl.style.display = 'none';
		modalEl.setAttribute('aria-hidden', 'true');
	};

	const openModal = () => {
		const modalEl = document.getElementById('userListModal');
		if (!modalEl) {
			return;
		}

		if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
			const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
			modal.show();
			return;
		}

		modalEl.classList.add('show');
		modalEl.style.display = 'block';
		modalEl.removeAttribute('aria-hidden');
	};

	const getSelectedUsers = () => {
		const checkboxes = document.querySelectorAll('.user-checkbox:checked');
		const selectedUsers = [];
		checkboxes.forEach((checkbox) => {
			selectedUsers.push(checkbox.getAttribute('data-user-id'));
		});
		return selectedUsers;
	};

	const handleStartConversation = async () => {
		const selectedUsers = getSelectedUsers();
		if (selectedUsers.length === 0) {
			alert('Veuillez sélectionner au moins un utilisateur.');
			return;
		}

		const baseUrl = getBaseUrl();
		try {
			const response = await fetch(`${baseUrl}/api/conversations`, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'Accept': 'application/json'
				},
				credentials: 'same-origin',
				body: JSON.stringify({
					userIds: selectedUsers
				})
			});

			const data = await response.json();

			if (!response.ok || data.status !== 'success') {
				throw new Error(data.message || 'Unable to create conversation');
			}

			console.log('Conversation created:', data.data);
			alert(`Conversation créée avec ${selectedUsers.length} utilisateur(s)`);
			closeModal();
			// TODO: Redirect to the new conversation
		} catch (error) {
			console.error('handleStartConversation error:', error);
			alert('Erreur lors de la création de la conversation.');
		}
	};

	const AfficherUtilisateurs = async () => {
		const baseUrl = getBaseUrl();
		try {
			const response = await fetch(`${baseUrl}/api/messages/users`, {
				method: 'GET',
				headers: {
					'Accept': 'application/json'
				},
				credentials: 'same-origin'
			});

			const data = await response.json();

			if (!response.ok || data.success !== true) {
				throw new Error(data.message || 'Unable to load users');
			}

			renderUserList(data.users);
			openModal();
		} catch (error) {
			console.error('AfficherUtilisateurs error:', error);
			alert('Impossible de charger la liste des utilisateurs.');
		}
	};

	window.AfficherUtilisateurs = AfficherUtilisateurs;
	window.handleStartConversation = handleStartConversation;
	window.closeModal = closeModal;
	window.loadConversations = loadConversations;

	// Override Alpine.js messagesComponent to load real data
	document.addEventListener('alpine:init', () => {
		if (window.Alpine && window.Alpine.data) {
			const originalData = window.Alpine.data('messagesComponent');
			
			window.Alpine.data('messagesComponent', () => {
				const component = typeof originalData === 'function' ? originalData() : originalData;
				
				// Override init to load real conversations
				const originalInit = component.init;
				component.init = async function() {
					// Load conversations from API
					const conversations = await loadConversations();
					
					if (conversations && conversations.length > 0) {
						this.conversations = conversations;
					}
					
					// Call original init logic (filtering, etc.)
					this.filterConversations();
					
					if (window.innerWidth >= 992 && this.conversations.length > 0) {
						this.selectConversation(this.conversations[0]);
					}
				};
				
				return component;
			});
		}
	});

	document.addEventListener('DOMContentLoaded', async () => {
		const buttons = document.querySelectorAll('[data-new-message]');
		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				AfficherUtilisateurs();
			});
		});

		// Attach close handlers for modal
		const closeButtons = document.querySelectorAll('[data-bs-dismiss="modal"]');
		closeButtons.forEach((button) => {
			button.addEventListener('click', () => {
				closeModal();
			});
		});

		// Load conversations into Alpine component if it exists
		setTimeout(async () => {
			const messagesContainer = document.querySelector('[x-data="messagesComponent"]');
			if (messagesContainer && messagesContainer._x_dataStack) {
				const alpineData = messagesContainer._x_dataStack[0];
				if (alpineData) {
					const conversations = await loadConversations();
					if (conversations && conversations.length > 0) {
						alpineData.conversations = conversations;
						alpineData.filterConversations();
					}
				}
			}
		}, 500);
	});
})();
