import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom'
import { Toaster } from 'react-hot-toast'
import { useAuthStore } from './store/authStore'
import Layout from './components/Layout'

// Pages publiques
import LoginPage from './pages/LoginPage'
import RegisterPage from './pages/RegisterPage'

// Pages membres
import MemberDashboard from './pages/MemberDashboard'
import CoursesPage from './pages/CoursesPage'
import MyReservations from './pages/MyReservations'
import MembershipPage from './pages/MembershipPage'
import ShopPage from './pages/ShopPage'
import QRCodePage from './pages/QRCodePage'
import ProfilePage from './pages/ProfilePage'

// Pages coach
import CoachDashboard from './pages/CoachDashboard'

// Pages admin
import AdminDashboard from './pages/AdminDashboard'

// Routes protégées
const ProtectedRoute = ({ children, requiredRole = null }) => {
  const { user } = useAuthStore()

  if (!user) {
    return <Navigate to="/login" />
  }

  if (requiredRole && !user.roles?.some(r => r.name === requiredRole)) {
    return <Navigate to="/" />
  }

  return children
}

export default function App() {
  const { user } = useAuthStore()

  return (
    <Router>
      <Toaster position="top-right" />
      <Routes>
        {/* Routes publiques */}
        <Route path="/login" element={<LoginPage />} />
        <Route path="/register" element={<RegisterPage />} />

        {/* Routes protégées */}
        <Route
          element={
            user ? <Layout /> : <Navigate to="/login" />
          }
        >
          {/* Membre */}
          <Route path="/" element={<MemberDashboard />} />
          <Route path="/courses" element={<CoursesPage />} />
          <Route path="/my-reservations" element={<MyReservations />} />
          <Route path="/membership" element={<MembershipPage />} />
          <Route path="/shop" element={<ShopPage />} />
          <Route path="/qr-code" element={<QRCodePage />} />
          <Route path="/profile" element={<ProfilePage />} />

          {/* Coach */}
          <Route
            path="/coach-dashboard"
            element={
              <ProtectedRoute requiredRole="coach">
                <CoachDashboard />
              </ProtectedRoute>
            }
          />

          {/* Admin */}
          <Route
            path="/admin-dashboard"
            element={
              <ProtectedRoute requiredRole="admin">
                <AdminDashboard />
              </ProtectedRoute>
            }
          />
        </Route>

        {/* 404 */}
        <Route path="*" element={<Navigate to="/" />} />
      </Routes>
    </Router>
  )
}
