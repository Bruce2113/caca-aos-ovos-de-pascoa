const express = require('express');
const Shopping = require('../models/Shopping');
const router = express.Router();

router.get('/', async (req,res)=>{
  const lista = await Shopping.find().sort({ createdAt:-1 });
  res.json(lista);
});

router.post('/', async (req,res)=>{
  try {
    const item = await Shopping.create(req.body);
    res.status(201).json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

router.patch('/:id', async (req,res)=>{
  try {
    const item = await Shopping.findByIdAndUpdate(req.params.id, req.body, { new:true });
    res.json(item);
  } catch(err) {
    res.status(400).json({ ok:false, message: err.message });
  }
});

module.exports = router;
