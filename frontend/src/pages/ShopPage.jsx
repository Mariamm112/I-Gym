import { useEffect, useState } from 'react'
import { shopService } from '../services/api'
import toast from 'react-hot-toast'
import { FiShoppingCart, FiFilter } from 'react-icons/fi'

export default function ShopPage() {
  const [products, setProducts] = useState([])
  const [categories, setCategories] = useState([])
  const [selectedCategory, setSelectedCategory] = useState(null)
  const [cart, setCart] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadProducts()
    loadCategories()
  }, [selectedCategory])

  const loadProducts = async () => {
    try {
      const params = selectedCategory ? { category: selectedCategory } : {}
      const data = await shopService.getProducts(params)
      setProducts(data.data || [])
    } catch (error) {
      toast.error('Erreur lors du chargement')
    } finally {
      setLoading(false)
    }
  }

  const loadCategories = async () => {
    try {
      const data = await shopService.getCategories()
      setCategories(data)
    } catch (error) {
      console.error(error)
    }
  }

  const addToCart = (product) => {
    const existing = cart.find(item => item.product_id === product.id)
    if (existing) {
      setCart(cart.map(item =>
        item.product_id === product.id
          ? { ...item, quantity: item.quantity + 1 }
          : item
      ))
    } else {
      setCart([...cart, { product_id: product.id, quantity: 1, product }])
    }
    toast.success(`${product.name} ajouté au panier`)
  }

  const totalPrice = cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0)

  return (
    <div className="space-y-6">
      <h1 className="text-3xl font-bold text-white">Boutique & Buvette</h1>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Produits */}
        <div className="lg:col-span-2">
          {/* Filtres */}
          <div className="mb-6 flex items-center space-x-4">
            <FiFilter className="text-lime-400" />
            <select
              value={selectedCategory || ''}
              onChange={(e) => setSelectedCategory(e.target.value || null)}
              className="input-field"
            >
              <option value="">Toutes les catégories</option>
              {categories.map((cat) => (
                <option key={cat} value={cat}>
                  {cat}
                </option>
              ))}
            </select>
          </div>

          {/* Grille de produits */}
          {loading ? (
            <div className="text-center py-12">
              <p className="text-gray-400">Chargement...</p>
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              {products.map((product) => (
                <div key={product.id} className="card">
                  <div className="mb-4">
                    {product.image_url && (
                      <img
                        src={product.image_url}
                        alt={product.name}
                        className="w-full h-40 object-cover rounded-lg mb-4"
                      />
                    )}
                    <h3 className="text-lg font-bold text-white">{product.name}</h3>
                    <p className="text-sm text-gray-400 mb-2">{product.category}</p>
                  </div>
                  <div className="flex items-center justify-between">
                    <span className="text-xl font-bold text-lime-400">{product.price}€</span>
                    <span className={`text-xs ${
                      product.stock_quantity <= 0
                        ? 'text-red-400'
                        : product.stock_quantity <= 5
                        ? 'text-orange-400'
                        : 'text-green-400'
                    }`}>
                      {product.stock_quantity > 0 ? `${product.stock_quantity} en stock` : 'Rupture'}
                    </span>
                  </div>
                  <button
                    onClick={() => addToCart(product)}
                    disabled={product.stock_quantity <= 0}
                    className="w-full btn-primary mt-4 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    Ajouter
                  </button>
                </div>
              ))}
            </div>
          )}
        </div>

        {/* Panier */}
        <div className="card h-fit sticky top-24">
          <h2 className="text-xl font-bold text-white mb-4 flex items-center space-x-2">
            <FiShoppingCart />
            <span>Panier ({cart.length})</span>
          </h2>
          <div className="space-y-3 mb-4">
            {cart.length === 0 ? (
              <p className="text-gray-400 text-sm">Votre panier est vide</p>
            ) : (
              cart.map((item) => (
                <div key={item.product_id} className="flex justify-between text-sm">
                  <span className="text-gray-300">{item.product.name}</span>
                  <span className="text-white">x{item.quantity}</span>
                </div>
              ))
            )}
          </div>
          <div className="border-t border-gray-700 pt-4">
            <div className="flex justify-between mb-4">
              <span className="text-white font-bold">Total:</span>
              <span className="text-lime-400 font-bold text-lg">{totalPrice.toFixed(2)}€</span>
            </div>
            <button
              disabled={cart.length === 0}
              className="w-full btn-primary disabled:opacity-50"
            >
              Passer la commande
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}
