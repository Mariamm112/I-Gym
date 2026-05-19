import { useAuthStore } from '../store/authStore'

const API_URL = import.meta.env.VITE_API_URL

const getHeaders = () => {
  const token = useAuthStore.getState().token
  return {
    'Content-Type': 'application/json',
    ...(token && { Authorization: `Bearer ${token}` }),
  }
}

// Authentification
export const authService = {
  login: (email, password) =>
    fetch(`${API_URL}/auth/login`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({ email, password }),
    }).then(r => r.json()),

  register: (userData) =>
    fetch(`${API_URL}/auth/register`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify(userData),
    }).then(r => r.json()),

  logout: () =>
    fetch(`${API_URL}/auth/logout`, {
      method: 'POST',
      headers: getHeaders(),
    }).then(r => r.json()),

  getProfile: () =>
    fetch(`${API_URL}/auth/profile`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  updateProfile: (data) =>
    fetch(`${API_URL}/auth/profile`, {
      method: 'PUT',
      headers: getHeaders(),
      body: JSON.stringify(data),
    }).then(r => r.json()),

  changePassword: (currentPassword, newPassword) =>
    fetch(`${API_URL}/auth/change-password`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({ current_password: currentPassword, new_password: newPassword }),
    }).then(r => r.json()),
}

// Courses
export const courseService = {
  getAll: (params = {}) => {
    const query = new URLSearchParams(params).toString()
    return fetch(`${API_URL}/courses${query ? '?' + query : ''}`, {
      headers: getHeaders(),
    }).then(r => r.json())
  },

  getById: (id) =>
    fetch(`${API_URL}/courses/${id}`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  getCategories: () =>
    fetch(`${API_URL}/courses/categories`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  getCapacityStatus: (courseId) =>
    fetch(`${API_URL}/courses/${courseId}/capacity-status`, {
      headers: getHeaders(),
    }).then(r => r.json()),
}

// Réservations
export const reservationService = {
  getMyReservations: (page = 1) =>
    fetch(`${API_URL}/reservations/my?page=${page}`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  create: (courseId, scheduleId) =>
    fetch(`${API_URL}/reservations`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({ course_id: courseId, course_schedule_id: scheduleId }),
    }).then(r => r.json()),

  cancel: (reservationId, reason) =>
    fetch(`${API_URL}/reservations/${reservationId}/cancel`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({ reason }),
    }).then(r => r.json()),

  getAvailableSlots: (courseId) =>
    fetch(`${API_URL}/reservations/available-slots?course_id=${courseId}`, {
      headers: getHeaders(),
    }).then(r => r.json()),
}

// Abonnements
export const membershipService = {
  getMyMemberships: (page = 1) =>
    fetch(`${API_URL}/memberships/my?page=${page}`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  getActive: () =>
    fetch(`${API_URL}/memberships/active`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  create: (membershipType, startDate, autoRenew = false) =>
    fetch(`${API_URL}/memberships`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({ membership_type: membershipType, start_date: startDate, auto_renew: autoRenew }),
    }).then(r => r.json()),

  renew: (membershipId) =>
    fetch(`${API_URL}/memberships/${membershipId}/renew`, {
      method: 'POST',
      headers: getHeaders(),
    }).then(r => r.json()),

  getPaymentHistory: (page = 1) =>
    fetch(`${API_URL}/memberships/payments/history?page=${page}`, {
      headers: getHeaders(),
    }).then(r => r.json()),
}

// Shop
export const shopService = {
  getProducts: (params = {}) => {
    const query = new URLSearchParams(params).toString()
    return fetch(`${API_URL}/shop/products${query ? '?' + query : ''}`, {
      headers: getHeaders(),
    }).then(r => r.json())
  },

  getCategories: () =>
    fetch(`${API_URL}/shop/categories`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  createOrder: (items, pickupDate, notes = '') =>
    fetch(`${API_URL}/shop/orders`, {
      method: 'POST',
      headers: getHeaders(),
      body: JSON.stringify({ items, pickup_date: pickupDate, notes }),
    }).then(r => r.json()),

  getMyOrders: (page = 1) =>
    fetch(`${API_URL}/shop/orders/my?page=${page}`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  cancelOrder: (orderId) =>
    fetch(`${API_URL}/shop/orders/${orderId}/cancel`, {
      method: 'POST',
      headers: getHeaders(),
    }).then(r => r.json()),
}

// QR Codes
export const qrCodeService = {
  getMyQRCode: () =>
    fetch(`${API_URL}/qr-codes/my`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  regenerate: () =>
    fetch(`${API_URL}/qr-codes/regenerate`, {
      method: 'POST',
      headers: getHeaders(),
    }).then(r => r.json()),

  download: () =>
    fetch(`${API_URL}/qr-codes/download`, {
      headers: getHeaders(),
    }),
}

// Notifications
export const notificationService = {
  getAll: (page = 1) =>
    fetch(`${API_URL}/notifications?page=${page}`, {
      headers: getHeaders(),
    }).then(r => r.json()),

  markAsRead: (notificationId) =>
    fetch(`${API_URL}/notifications/${notificationId}/read`, {
      method: 'POST',
      headers: getHeaders(),
    }).then(r => r.json()),

  markAllAsRead: () =>
    fetch(`${API_URL}/notifications/read-all`, {
      method: 'POST',
      headers: getHeaders(),
    }).then(r => r.json()),
}
