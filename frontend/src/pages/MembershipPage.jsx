import { useEffect, useState } from 'react'
import { membershipService } from '../services/api'
import toast from 'react-hot-toast'
import { FiCreditCard, FiRefreshCw, FiLock } from 'react-icons/fi'

export default function MembershipPage() {
  const [membership, setMembership] = useState(null)
  const [memberships, setMemberships] = useState([])
  const [loading, setLoading] = useState(true)
  const [showUpgrade, setShowUpgrade] = useState(false)

  useEffect(() => {
    loadData()
  }, [])

  const loadData = async () => {
    try {
      const active = await membershipService.getActive()
      setMembership(active.membership)
      const all = await membershipService.getMyMemberships()
      setMemberships(all.data || [])
    } catch (error) {
      toast.error('Erreur lors du chargement')
    } finally {
      setLoading(false)
    }
  }

  const handleRenew = async () => {
    try {
      await membershipService.renew(membership.id)
      toast.success('Abonnement renouvelé!')
      loadData()
    } catch (error) {
      toast.error('Erreur lors du renouvellement')
    }
  }

  const membershipPlans = [
    { type: 'monthly', label: 'Mensuel', price: 49.99 },
    { type: 'quarterly', label: 'Trimestriel', price: 129.99 },
    { type: 'annual', label: 'Annuel', price: 449.99 },
    { type: 'premium', label: 'Premium', price: 99.99 },
  ]

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Mon Abonnement</h1>

      {loading ? (
        <div className="text-center py-12">
          <p className="text-gray-400">Chargement...</p>
        </div>
      ) : (
        <>
          {/* Abonnement actuel */}
          {membership && (
            <div className="card border-l-4 border-lime-400">
              <div className="flex items-center justify-between mb-4">
                <h2 className="text-2xl font-bold text-lime-400">Abonnement Actif</h2>
                <FiCreditCard className="text-lime-400" size={32} />
              </div>
              <div className="space-y-4">
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <p className="text-gray-400 text-sm">Type</p>
                    <p className="text-white font-bold">{membership.membership_type}</p>
                  </div>
                  <div>
                    <p className="text-gray-400 text-sm">Montant</p>
                    <p className="text-lime-400 font-bold">{membership.price}€</p>
                  </div>
                  <div>
                    <p className="text-gray-400 text-sm">Date de début</p>
                    <p className="text-white">{new Date(membership.start_date).toLocaleDateString('fr-FR')}</p>
                  </div>
                  <div>
                    <p className="text-gray-400 text-sm">Date d'expiration</p>
                    <p className="text-white">{new Date(membership.end_date).toLocaleDateString('fr-FR')}</p>
                  </div>
                </div>
                <button
                  onClick={handleRenew}
                  className="w-full btn-secondary flex items-center justify-center space-x-2 mt-4"
                >
                  <FiRefreshCw />
                  <span>Renouveler</span>
                </button>
              </div>
            </div>
          )}

          {/* Forfaits disponibles */}
          <div>
            <h2 className="text-2xl font-bold text-white mb-4">Nos Forfaits</h2>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
              {membershipPlans.map((plan) => (
                <div key={plan.type} className="card hover:shadow-lg transition-shadow">
                  <h3 className="text-lg font-bold text-lime-400 mb-2">{plan.label}</h3>
                  <p className="text-3xl font-bold text-white mb-4">{plan.price}€</p>
                  <button className="w-full btn-primary">Souscrire</button>
                </div>
              ))}
            </div>
          </div>

          {/* Historique des paiements */}
          <div className="card">
            <h2 className="text-2xl font-bold text-white mb-4">Historique des Paiements</h2>
            <div className="overflow-x-auto">
              <table className="w-full text-sm">
                <thead>
                  <tr className="border-b border-gray-700">
                    <th className="text-left py-2 text-gray-400">Date</th>
                    <th className="text-left py-2 text-gray-400">Montant</th>
                    <th className="text-left py-2 text-gray-400">Statut</th>
                  </tr>
                </thead>
                <tbody>
                  {memberships.map((m) => (
                    <tr key={m.id} className="border-b border-gray-800 hover:bg-gray-700">
                      <td className="py-2 text-white">{new Date(m.created_at).toLocaleDateString('fr-FR')}</td>
                      <td className="py-2 text-lime-400">{m.price}€</td>
                      <td className="py-2">
                        <span className={`badge ${m.status === 'active' ? 'badge-success' : 'badge-warning'}`}>
                          {m.status}
                        </span>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </>
      )}
    </div>
  )
}
