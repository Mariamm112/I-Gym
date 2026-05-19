import { useEffect, useState } from 'react'
import { useAuthStore } from '../store/authStore'
import { membershipService } from '../services/api'
import { FiCreditCard, FiCalendar, FiCheck } from 'react-icons/fi'

export default function MemberDashboard() {
  const { user } = useAuthStore()
  const [membership, setMembership] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const loadMembership = async () => {
      try {
        const data = await membershipService.getActive()
        setMembership(data.membership)
      } catch (error) {
        console.error(error)
      } finally {
        setLoading(false)
      }
    }
    loadMembership()
  }, [])

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Tableau de Bord</h1>

      {/* Bienvenue */}
      <div className="card">
        <h2 className="text-2xl font-bold mb-2 text-lime-400">Bienvenue, {user?.firstname}!</h2>
        <p className="text-gray-300">Prêt pour votre prochaine séance?</p>
      </div>

      {/* Abonnement actif */}
      {membership && (
        <div className="card border-l-4 border-lime-400">
          <div className="flex items-center justify-between">
            <div>
              <h3 className="text-xl font-bold text-white mb-2">Abonnement Actif</h3>
              <p className="text-gray-300 mb-4">Type: {membership.membership_type}</p>
              <div className="flex items-center space-x-2 text-green-400">
                <FiCheck />
                <span>Expire le {new Date(membership.end_date).toLocaleDateString('fr-FR')}</span>
              </div>
            </div>
            <FiCreditCard className="text-lime-400" size={48} />
          </div>
        </div>
      )}

      {/* Grille de statistiques */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="card">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-400 text-sm">Réservations ce mois</p>
              <p className="text-3xl font-bold text-lime-400">5</p>
            </div>
            <FiCalendar className="text-electric-blue" size={32} />
          </div>
        </div>

        <div className="card">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-400 text-sm">Séances complétées</p>
              <p className="text-3xl font-bold text-electric-blue">23</p>
            </div>
            <FiCheck className="text-green-500" size={32} />
          </div>
        </div>

        <div className="card">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-400 text-sm">Progression</p>
              <p className="text-3xl font-bold text-orange-400">78%</p>
            </div>
            <div className="text-orange-400" size={32}>📈</div>
          </div>
        </div>
      </div>

      {/* Prochains cours */}
      <div className="card">
        <h3 className="text-xl font-bold text-white mb-4">Prochains Cours</h3>
        <div className="space-y-3">
          <div className="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
            <div>
              <p className="font-semibold text-white">CrossFit</p>
              <p className="text-sm text-gray-400">Demain - 08:00</p>
            </div>
            <button className="btn-primary px-4 py-2">Voir détails</button>
          </div>
        </div>
      </div>
    </div>
  )
}
