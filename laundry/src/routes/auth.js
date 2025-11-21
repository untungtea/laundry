const express = require('express');
const router = express.Router();
const { User } = require('../models');
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');

router.post('/register', async (req,res)=>{
    const { name, username, phone, password } = req.body;
    const hash = await bcrypt.hash(password, 10);
    const user = await User.create({ name, username, phone, password: hash });
    const token = jwt.sign({ id: user.id }, process.env.JWT_SECRET);
    res.json({ user: { id: user.id, username: user.username }, token });
});

router.post('/login', async (req,res)=>{
    const { username, password } = req.body;
    const user = await User.findOne({ where: { username } });
    if(!user) return res.status(401).json({ message: 'invalid' });
    const ok = await bcrypt.compare(password, user.password);
    if(!ok) return res.status(401).json({ message: 'invalid' });
    const token = jwt.sign({ id: user.id }, process.env.JWT_SECRET);
    res.json({ token });
});

module.exports = router;
