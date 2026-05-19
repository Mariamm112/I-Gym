import { useAuthStore } from '../store/authStore'
import { authService } from '../services/api'
import { useState } from 'react'
import toast from 'react-hot-toast'
import { FiSave, FiKey } from 'react-icons/fi'

export default function ProfilePage() {
  const { user, setUser } = useAuthStore()
  const [formData, setFormData] = useState({
    firstname: user?.firstname || '',
    lastname: user?.lastname || '',
    phone: user?.phone || '',
    email: user?.email || '',
    city: user?.city || '',
    address: user?.address || '',
  })
  const [showPasswordChange, setShowPasswordChange] = useState(false)
  const [passwordForm, setPasswordForm] = useState({
    current_password: '',
    new_password: '',
    new_password_confirmation: '',
  })

  const handleUpdateProfile = async (e) => {
    e.preventDefault()
    try {
      const result = await authService.updateProfile(formData)
      setUser(result.user)
      toast.success('Profil mis à jour!')
    } catch (error) {
      toast.error('Erreur')
    }
  }

  const handleChangePassword = async (e) => {
    e.preventDefault()
    if (passwordForm.new_password !== passwordForm.new_password_confirmation) {
      toast.error('Les nouveaux mots de passe ne correspondent pas')
      return
    }
    try {
      await authService.changePassword(passwordForm.current_password, passwordForm.new_password)
      toast.success('Mot de passe changé!')
      setPasswordForm({ current_password: '', new_password: '', new_password_confirmation: '' })
      setShowPasswordChange(false)
    } catch (error) {
      toast.error('Erreur')
    }
  }

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Mon Profil</h1>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Informations personnelles */}
        <div className="lg:col-span-2">
          <div className="card">
            <h2 className="text-2xl font-bold text-white mb-6">Informations Personnelles</h2>
            <form onSubmit={handleUpdateProfile} className="space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <input
                  type="text"
                  placeholder="Prénom"
                  value={formData.firstname}
                  onChange={(e) => setFormData({ ...formData, firstname: e.target.value })}
                  className="input-field"
                />
                <input
                  type="text"
                  placeholder="Nom"
                  value={formData.lastname}
                  onChange={(e) => setFormData({ ...formData, lastname: e.target.value })}
                  className="input-field"
                />
              </div>
              <input
                type="email"
                placeholder="Email"
                value={formData.email}
                disabled
                className="input-field opacity-50"
              />
              <input
                type="tel"
                placeholder="Téléphone"
                value={formData.phone}
                onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                className="input-field"
              />
              <input
                type="text"
                placeholder="Adresse"
                value={formData.address}
                onChange={(e) => setFormData({ ...formData, address: e.target.value })}
                className="input-field"
              />
              <input
                type="text"
                placeholder="Ville"
                value={formData.city}
                onChange={(e) => setFormData({ ...formData, city: e.target.value })}
                className="input-field"
              />
              <button type="submit" className="btn-primary flex items-center space-x-2">
                <FiSave />
                <span>Enregistrer</span>
              </button>
            </form>
          </div>
        </div>

        {/* Changement de mot de passe */}
        <div>
          <div className="card">
            <h2 className="text-xl font-bold text-white mb-6">Sécurité</h2>
            {!showPasswordChange ? (
              <button
                onClick={() => setShowPasswordChange(true)}
                className="w-full btn-secondary flex items-center justify-center space-x-2"
              >
                <FiKey />
                <span>Changer le mot de passe</span>
              </button>
            ) : (
              <form onSubmit={handleChangePassword} className="space-y-4">
                <input
                  type="password"
                  placeholder="Mot de passe actuel"
                  value={passwordForm.current_password}
                  onChange={(e) => setPasswordForm({ ...passwordForm, current_password: e.target.value })}
                  className="input-field"
                  required
                />
                <input
                  type="password"
                  placeholder="Nouveau mot de passe"
                  value={passwordForm.new_password}
                  onChange={(e) => setPasswordForm({ ...passwordForm, new_password: e.target.value })}
                  className="input-field"
                  required
                />
                <input
                  type="password"
                  placeholder="Confirmer le mot de passe"
                  value={passwordForm.new_password_confirmation}
                  onChange={(e) => setPasswordForm({ ...passwordForm, new_password_confirmation: e.target.value })}
                  className="input-field"
                  required
                />
                <button type="submit" className="btn-primary w-full">
                  Valider
                </button>
                <button
                  type="button"
                  onClick={() => setShowPasswordChange(false)}
                  className="btn-secondary w-full"
                >
                  Annuler
                </button>
              </form>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}
