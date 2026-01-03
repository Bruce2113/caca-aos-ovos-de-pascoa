const express = require('express');
const Ovo = require('../models/Ovo');
const router = express.Router();

router.get('/', async (req,res)=>{
  const filtro = {};
  if (req.query.shoppingId) filtro.shopping = req.query.shoppingId;
  if (req.query.campanhaId) filtro.campanha = req.query.campanhaId;
  const lista = await Ovo.find(filtro).sort({ createdAt:-1 });
  res.json(lista);
});

router.post('/', async (req,res)=>{
  try {
    const item = await Ovo.create(req.body);
    res.status(201).json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

router.patch('/:id', async (req,res)=>{
  try {
    const item = await Ovo.findByIdAndUpdate(req.params.id, req.body, { new:true });
    res.json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

module.exports = router;
