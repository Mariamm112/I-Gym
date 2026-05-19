export default function AdminDashboard() {
  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Dashboard Administrateur</h1>

      <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div className="card">
          <p className="text-gray-400 text-sm">Adhérents totaux</p>
          <p className="text-3xl font-bold text-lime-400">234</p>
        </div>
        <div className="card">
          <p className="text-gray-400 text-sm">Abonnements actifs</p>
          <p className="text-3xl font-bold text-electric-blue">189</p>
        </div>
        <div className="card">
          <p className="text-gray-400 text-sm">Revenus (mois)</p>
          <p className="text-3xl font-bold text-orange-400">12,450€</p>
        </div>
        <div className="card">
          <p className="text-gray-400 text-sm">Taux d'occupation</p>
          <p className="text-3xl font-bold text-green-400">85%</p>
        </div>
      </div>

      <div className="card">
        <h2 className="text-2xl font-bold text-white mb-4">Alertes Important</h2>
        <div className="space-y-3">
          <div className="bg-red-900 border-l-4 border-red-500 p-4 rounded">
            <p className="text-red-200">Surfréquentation: Le CrossFit est à capacité maximale!</p>
          </div>
          <div className="bg-orange-900 border-l-4 border-orange-500 p-4 rounded">
            <p className="text-orange-200">10 abonnements expirent cette semaine</p>
          </div>
          <div className="bg-orange-900 border-l-4 border-orange-500 p-4 rounded">
            <p className="text-orange-200">Stock faible: Protéines (5 unités restantes)</p>
          </div>
        </div>
      </div>
    </div>
  )
}
