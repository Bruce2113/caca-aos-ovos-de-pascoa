const express = require('express');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const AdminUser = require('../models/AdminUser');

const router = express.Router();

// POST /api/auth/register (para bootstrap - remover em produção)
router.post('/register', async (req, res) => {
  try {
    const { nome, email, senha, perfil } = req.body;
    const exists = await AdminUser.findOne({ email });
    if (exists) return res.status(400).json({ ok:false, message:'E-mail já cadastrado' });

    const senhaHash = await bcrypt.hash(senha, 10);
    const user = await AdminUser.create({ nome, email, senhaHash, perfil: perfil || 'MASTER' });

    res.status(201).json({ ok:true, id: user._id });
  } catch (err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

// POST /api/auth/login
router.post('/login', async (req, res) => {
  try {
    const { email, senha } = req.body;
    const user = await AdminUser.findOne({ email, ativo:true });
    if (!user) return res.status(401).json({ ok:false, message:'Credenciais inválidas' });

    const ok = await bcrypt.compare(senha, user.senhaHash);
    if (!ok) return res.status(401).json({ ok:false, message:'Credenciais inválidas' });

    const token = jwt.sign(
      { id: user._id, perfil: user.perfil, email: user.email },
      process.env.JWT_SECRET || 'troque-este-segredo',
      { expiresIn: '8h' }
    );

    res.json({ ok:true, token, perfil: user.perfil, nome: user.nome });
  } catch (err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

module.exports = router;
